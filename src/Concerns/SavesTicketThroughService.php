<?php

declare(strict_types=1);

namespace JeffersonGoncalves\FilamentHelpDesk\Concerns;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use JeffersonGoncalves\HelpDesk\Exceptions\InvalidStatusTransitionException;
use JeffersonGoncalves\HelpDesk\Models\Ticket;
use JeffersonGoncalves\HelpDesk\Services\TicketService;

/**
 * Saves an edited ticket through TicketService instead of writing the model
 * directly. The service is what checks the status transition, keeps closed_at
 * in step and fires the events behind the notifications, the history and the
 * SLA pause tracking.
 */
trait SavesTicketThroughService
{
    /**
     * Saves the submitted fields and operator in one write, then fires
     * TicketAssigned when the ticket got another operator. When either step
     * fails, nothing stays saved.
     *
     * @param  Ticket  $record
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException When the status transition is not allowed.
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $ticketService = app(TicketService::class);
        $performer = Filament::auth()->user();
        $newOperator = null;

        if (array_key_exists('assigned_to_id', $data)) {
            // Resolved before anything is written: an operator deleted in the
            // meantime must not leave the ticket half saved.
            $operator = $data['assigned_to_id'] === null
                ? null
                : config('help-desk.models.operator')::findOrFail($data['assigned_to_id']);

            $data['assigned_to_type'] = $operator?->getMorphClass();
            $data['assigned_to_id'] = $operator?->getKey();

            $newOperator = $operator !== null && ! $this->isAssignedTo($record, $operator) ? $operator : null;
        }

        try {
            // The operator is part of the same write as the other fields. The
            // service fires its events after that write, so an assignment that
            // cannot be saved never follows a status event that is already out.
            // The transaction is for what comes after it: a TicketAssigned
            // listener that throws takes the saved fields back with it.
            $record->getConnection()->transaction(function () use ($ticketService, $record, $data, $performer, $newOperator): void {
                $ticketService->update($record, $data, $performer);

                if ($newOperator !== null) {
                    // Nothing is left to write here, this fires TicketAssigned.
                    $ticketService->assign($record, $newOperator, $performer);
                }
            });
        } catch (InvalidStatusTransitionException $exception) {
            throw ValidationException::withMessages([
                $this->form->getStatePath().'.status' => $exception->getMessage(),
            ]);
        }

        return $record;
    }

    /**
     * Whether the ticket already has this operator, who then must not be
     * notified again.
     */
    private function isAssignedTo(Ticket $ticket, Model $operator): bool
    {
        return $ticket->assigned_to_type === $operator->getMorphClass()
            && (string) $ticket->assigned_to_id === (string) $operator->getKey();
    }
}
