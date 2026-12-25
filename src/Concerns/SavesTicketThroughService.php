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
     * @param  Ticket  $record
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $ticketService = app(TicketService::class);
        $performer = Filament::auth()->user();

        $changesOperator = array_key_exists('assigned_to_id', $data);
        $operatorId = $data['assigned_to_id'] ?? null;
        unset($data['assigned_to_id'], $data['assigned_to_type']);

        try {
            $ticketService->update($record, $data, $performer);
        } catch (InvalidStatusTransitionException $exception) {
            throw ValidationException::withMessages([
                $this->form->getStatePath().'.status' => $exception->getMessage(),
            ]);
        }

        if ($changesOperator) {
            $this->syncOperator($record, $operatorId, $ticketService, $performer);
        }

        return $record;
    }

    private function syncOperator(Ticket $ticket, int|string|null $operatorId, TicketService $ticketService, ?Model $performer): void
    {
        if ($operatorId === null) {
            if ($ticket->assigned_to_id !== null) {
                $ticketService->unassign($ticket, $performer);
            }

            return;
        }

        $operator = config('help-desk.models.operator')::findOrFail($operatorId);

        if ($ticket->assigned_to_type === $operator->getMorphClass() && (string) $ticket->assigned_to_id === (string) $operator->getKey()) {
            return;
        }

        $ticketService->assign($ticket, $operator, $performer);
    }
}
