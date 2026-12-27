<?php

use Illuminate\Support\Facades\Event;
use JeffersonGoncalves\FilamentHelpDesk\Operator\Resources\TicketResource\Pages\EditTicket;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\DepartmentFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\TicketFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\UserFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Models\User;
use JeffersonGoncalves\HelpDesk\Enums\TicketStatus;
use JeffersonGoncalves\HelpDesk\Events\TicketAssigned;
use JeffersonGoncalves\HelpDesk\Events\TicketClosed;
use JeffersonGoncalves\HelpDesk\Events\TicketStatusChanged;
use JeffersonGoncalves\HelpDesk\Events\TicketUpdated;
use JeffersonGoncalves\HelpDesk\Models\Ticket;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->operator = UserFactory::new()->create();

    filament()->setCurrentPanel(filament()->getPanel('operator'));

    $this->actingAs($this->operator);

    $this->ticket = fn (array $attributes = []) => TicketFactory::new()->create([
        'department_id' => DepartmentFactory::new()->create()->id,
        'user_type' => User::class,
        'user_id' => UserFactory::new()->create()->id,
        'status' => TicketStatus::Open,
        ...$attributes,
    ]);
});

it('can render the operator edit ticket page', function () {
    $department = DepartmentFactory::new()->create();
    $user = UserFactory::new()->create();

    $ticket = TicketFactory::new()->create([
        'department_id' => $department->id,
        'user_type' => User::class,
        'user_id' => $user->id,
    ]);

    livewire(EditTicket::class, [
        'record' => $ticket->uuid,
    ])
        ->assertSuccessful();
});

it('saves a status change through the ticket service', function () {
    Event::fake([TicketStatusChanged::class, TicketClosed::class]);

    $ticket = ($this->ticket)();

    livewire(EditTicket::class, ['record' => $ticket->uuid])
        ->fillForm(['status' => TicketStatus::Closed->value])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($ticket->refresh())
        ->status->toBe(TicketStatus::Closed)
        ->closed_at->not->toBeNull();

    Event::assertDispatched(TicketStatusChanged::class, fn (TicketStatusChanged $event): bool => $event->performer?->is($this->operator));
    Event::assertDispatched(TicketClosed::class);
});

it('rejects a status transition that is not allowed', function () {
    $ticket = ($this->ticket)(['status' => TicketStatus::Closed]);

    livewire(EditTicket::class, ['record' => $ticket->uuid])
        ->fillForm(['title' => 'Changed title', 'status' => TicketStatus::OnHold->value])
        ->call('save')
        ->assertHasFormErrors(['status']);

    expect($ticket->refresh())
        ->status->toBe(TicketStatus::Closed)
        ->title->not->toBe('Changed title');
});

it('assigns and unassigns an operator through the ticket service', function () {
    Event::fake([TicketAssigned::class]);

    $ticket = ($this->ticket)();
    $assignee = UserFactory::new()->create();

    livewire(EditTicket::class, ['record' => $ticket->uuid])
        ->fillForm(['assigned_to_id' => $assignee->id])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($ticket->refresh()->assignedTo->is($assignee))->toBeTrue();

    // Saving again without touching the operator must not notify them twice.
    livewire(EditTicket::class, ['record' => $ticket->uuid])
        ->fillForm(['title' => 'Changed title'])
        ->call('save')
        ->assertHasNoFormErrors();

    Event::assertDispatchedTimes(TicketAssigned::class, 1);

    livewire(EditTicket::class, ['record' => $ticket->uuid])
        ->fillForm(['assigned_to_id' => null])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($ticket->refresh())
        ->title->toBe('Changed title')
        ->assigned_to_id->toBeNull()
        ->assigned_to_type->toBeNull();
});

it('saves nothing and fires no event when the assignment fails', function () {
    $ticket = ($this->ticket)();
    $title = $ticket->title;
    $fired = [];

    foreach ([TicketStatusChanged::class, TicketClosed::class, TicketUpdated::class, TicketAssigned::class] as $event) {
        Event::listen($event, function () use (&$fired, $event): void {
            $fired[] = $event;
        });
    }

    Ticket::updating(fn (Ticket $saving) => $saving->isDirty('assigned_to_id')
        ? throw new RuntimeException('Assignment failed')
        : null);

    expect(fn () => livewire(EditTicket::class, ['record' => $ticket->uuid])
        ->fillForm([
            'title' => 'Changed title',
            'status' => TicketStatus::Closed->value,
            'assigned_to_id' => $this->operator->id,
        ])
        ->call('save'))
        ->toThrow(RuntimeException::class, 'Assignment failed');

    expect($fired)->toBe([])
        ->and($ticket->refresh())
        ->title->toBe($title)
        ->status->toBe(TicketStatus::Open)
        ->closed_at->toBeNull()
        ->assigned_to_id->toBeNull();
});

it('saves nothing when a listener of the assignment fails', function () {
    $ticket = ($this->ticket)();
    $title = $ticket->title;

    Event::listen(TicketAssigned::class, fn () => throw new RuntimeException('Listener failed'));

    expect(fn () => livewire(EditTicket::class, ['record' => $ticket->uuid])
        ->fillForm([
            'title' => 'Changed title',
            'status' => TicketStatus::Closed->value,
            'assigned_to_id' => $this->operator->id,
        ])
        ->call('save'))
        ->toThrow(RuntimeException::class, 'Listener failed');

    expect($ticket->refresh())
        ->title->toBe($title)
        ->status->toBe(TicketStatus::Open)
        ->closed_at->toBeNull()
        ->assigned_to_id->toBeNull();
});
