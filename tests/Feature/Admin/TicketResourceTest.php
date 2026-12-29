<?php

use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Gate;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\TicketResource\Pages\ListTickets;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\TicketFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\UserFactory;
use JeffersonGoncalves\HelpDesk\Models\Ticket;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->admin = UserFactory::new()->create();

    filament()->setCurrentPanel(filament()->getPanel('admin'));

    $this->actingAs($this->admin);
});

it('can render the admin ticket list page', function () {
    livewire(ListTickets::class)
        ->assertSuccessful();
});

it('restores deleted tickets, one at a time and in bulk', function () {
    [$single, $first, $second] = TicketFactory::new()->count(3)->create();

    livewire(ListTickets::class)
        ->assertActionHidden(TestAction::make('restore')->table($single))
        ->assertActionHidden(TestAction::make('restore')->table()->bulk());

    Ticket::query()->get()->each->delete();

    livewire(ListTickets::class)
        ->filterTable('trashed', false)
        ->callAction(TestAction::make('restore')->table($single))
        ->selectTableRecords([$first, $second])
        ->callAction(TestAction::make('restore')->table()->bulk());

    expect(Ticket::count())->toBe(3);
});

it('offers no restore when the ticket policy refuses it', function () {
    $ticket = TicketFactory::new()->create();
    $ticket->delete();

    Gate::policy(Ticket::class, RefusesToRestoreTicketsPolicy::class);

    livewire(ListTickets::class)
        ->filterTable('trashed', false)
        ->assertCanSeeTableRecords([$ticket])
        ->assertActionHidden(TestAction::make('restore')->table($ticket))
        ->assertActionHidden(TestAction::make('restore')->table()->bulk());
});

class RefusesToRestoreTicketsPolicy
{
    public function restore(): bool
    {
        return false;
    }

    public function restoreAny(): bool
    {
        return false;
    }
}
