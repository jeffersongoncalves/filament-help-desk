<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\DepartmentResource\Pages\EditDepartment;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\DepartmentResource\RelationManagers\OperatorsRelationManager;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\DepartmentFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\UserFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Models\User;
use JeffersonGoncalves\HelpDesk\Models\Department;

use function Pest\Livewire\livewire;

beforeEach(function () {
    filament()->setCurrentPanel(filament()->getPanel('admin'));
    $this->actingAs(UserFactory::new()->create());

    $this->department = DepartmentFactory::new()->create();
    $this->operator = UserFactory::new()->create();
    $this->department->operators()->attach($this->operator->id, ['role' => 'operator']);
});

function emailEnabled($department, $operator): bool
{
    return (bool) $department->operators()->whereKey($operator->id)->first()->pivot->email_notifications;
}

it('qualifies the pivot with the help desk database when it differs from the operator one', function () {
    $original = config('help-desk.connection');
    $originalOperator = config('help-desk.models.operator');
    config()->set('database.connections.helpdesk', ['driver' => 'mysql', 'database' => 'helpdesk_db', 'prefix' => 'hd_']);
    config()->set('help-desk.connection', 'helpdesk');

    try {
        // An operator without its own connection runs on the help desk one: no qualification.
        expect((new Department)->operators()->getTable())->toBe('help_desk_department_operator');

        config()->set('help-desk.models.operator', MainConnectionOperator::class);
        $sql = (new Department)->operators()->toSql();

        expect($sql)->toContain('inner join "helpdesk_db"."hd_help_desk_department_operator" on')
            ->and($sql)->toContain('"helpdesk_db"."hd_help_desk_department_operator"."department_id"');
    } finally {
        // The package migrations roll back on the help desk connection at teardown.
        config()->set('help-desk.connection', $original);
        config()->set('help-desk.models.operator', $originalOperator);
    }
});

class MainConnectionOperator extends User
{
    protected $connection = 'testing';

    protected $table = 'users';
}

/** An operator in a database that holds no help desk table, as on another server. */
class OtherServerOperator extends User
{
    protected $connection = 'operators';

    protected $table = 'users';
}

function operatorsManager(Department $department)
{
    return livewire(OperatorsRelationManager::class, [
        'ownerRecord' => $department,
        'pageClass' => EditDepartment::class,
    ]);
}

function pivotRows(Department $department)
{
    return DB::table('help_desk_department_operator')->where('department_id', $department->id)->get();
}

it('toggles an operator email notifications for the department', function () {
    expect(emailEnabled($this->department, $this->operator))->toBeTrue();

    $component = operatorsManager($this->department);

    $component->callTableAction('toggleEmailNotifications', $this->operator);
    expect(emailEnabled($this->department, $this->operator))->toBeFalse();

    $component->callTableAction('toggleEmailNotifications', $this->operator);
    expect(emailEnabled($this->department, $this->operator))->toBeTrue();
});

it('attaches and detaches operators', function () {
    $other = UserFactory::new()->create();

    operatorsManager($this->department)
        ->assertCanSeeTableRecords([$this->operator])
        ->assertCanNotSeeTableRecords([$other])
        ->callTableAction('attach', data: ['recordId' => $other->id, 'role' => 'manager', 'email_notifications' => false])
        ->assertHasNoTableActionErrors()
        ->assertCanSeeTableRecords([$this->operator, $other])
        ->callTableAction('detach', $this->operator)
        ->assertCanNotSeeTableRecords([$this->operator]);

    expect(pivotRows($this->department))->toHaveCount(1)
        ->and(pivotRows($this->department)->first())
        ->operator_id->toEqual($other->id)
        ->role->toBe('manager')
        ->email_notifications->toEqual(0);
});

it('detaches operators in bulk', function () {
    $other = UserFactory::new()->create();
    $this->department->operators()->attach($other->id, ['role' => 'operator']);

    operatorsManager($this->department)->callTableBulkAction('detach', [$this->operator, $other]);

    expect(pivotRows($this->department))->toBeEmpty();
});

it('manages operators that live on another database server', function () {
    $originalOperator = config('help-desk.models.operator');
    config()->set('database.connections.operators', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']);
    Schema::connection('operators')->create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->string('password');
        $table->rememberToken();
        $table->timestamps();
    });
    config()->set('help-desk.models.operator', OtherServerOperator::class);

    try {
        $ada = OtherServerOperator::create(['name' => 'Ada', 'email' => 'ada@example.com', 'password' => 'x']);
        $grace = OtherServerOperator::create(['name' => 'Grace', 'email' => 'grace@example.com', 'password' => 'x']);

        operatorsManager($this->department)
            ->callTableAction('attach', data: ['recordId' => $ada->id, 'role' => 'operator', 'email_notifications' => true])
            ->assertHasNoTableActionErrors()
            ->assertCanSeeTableRecords([$ada])
            ->assertCanNotSeeTableRecords([$grace])
            ->searchTable('Ada')
            ->assertCountTableRecords(1)
            ->callTableAction('toggleEmailNotifications', $ada)
            ->callTableAction('detach', $ada)
            ->assertCountTableRecords(0);

        expect(pivotRows($this->department)->where('operator_type', OtherServerOperator::class))->toBeEmpty();
    } finally {
        config()->set('help-desk.models.operator', $originalOperator);
    }
});
