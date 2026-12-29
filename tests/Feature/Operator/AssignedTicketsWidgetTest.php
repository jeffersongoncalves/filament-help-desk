<?php

use JeffersonGoncalves\FilamentHelpDesk\Operator\Widgets\AssignedTicketsWidget;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\TicketFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\UserFactory;

use function Pest\Livewire\livewire;

it('links to the ticket only when the operator resource is registered', function () {
    $operator = UserFactory::new()->create();
    $this->actingAs($operator);
    filament()->setCurrentPanel(filament()->getPanel('operator'));

    $ticket = TicketFactory::new()->create([
        'assigned_to_type' => $operator->getMorphClass(),
        'assigned_to_id' => $operator->id,
    ]);

    livewire(AssignedTicketsWidget::class)
        ->assertCanSeeTableRecords([$ticket])
        ->assertTableActionVisible('view', $ticket);

    config()->set('filament-help-desk.operator.resource', null);

    livewire(AssignedTicketsWidget::class)
        ->assertCanSeeTableRecords([$ticket])
        ->assertTableActionHidden('view', $ticket);
});
