<?php

declare(strict_types=1);

namespace JeffersonGoncalves\FilamentHelpDesk\Concerns;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use JeffersonGoncalves\HelpDesk\Facades\HelpDesk;
use JeffersonGoncalves\HelpDesk\Models\Ticket;
use JeffersonGoncalves\HelpDesk\Models\TicketAttachment;
use League\Flysystem\UnableToReadFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Hands the files of a ticket to staff from its view page.
 *
 * The URL of the disk is no use on a private one. The page serves the file
 * itself and not a route next to it, so the middleware of the panel, its
 * tenant included, and the policy of the ticket apply to the file as well.
 */
trait DownloadsTicketAttachments
{
    abstract public function getTicket(): Ticket;

    public function downloadAttachment(string $uuid): ?StreamedResponse
    {
        abort_unless(Str::isUuid($uuid), 404);

        $ticket = $this->getTicket();

        /** @var TicketAttachment $attachment */
        $attachment = $ticket->attachments()
            ->where('uuid', $uuid)
            // The files of a removed comment are not on the page either.
            ->where(fn (Builder $query) => $query->whereNull('comment_id')->orWhereHas('comment'))
            ->firstOrFail();

        try {
            $contents = HelpDesk::attachments()->contents($attachment, $ticket->uuid);
        } catch (UnableToReadFile $exception) {
            report($exception);

            $contents = '';
        }

        // A disk that does not throw gives nothing back for a missing file.
        if ($contents === '' && $attachment->file_size > 0) {
            Notification::make()
                ->title(__('filament-help-desk::filament-help-desk.notifications.attachment_unavailable'))
                ->danger()
                ->send();

            return null;
        }

        return response()->streamDownload(
            function () use ($contents): void {
                echo $contents;
            },
            // Refused or cut off in a header, and a name received by mail may have them.
            str_replace(['/', '\\', '"'], '-', $attachment->file_name),
            ['Content-Type' => $attachment->mime_type ?: 'application/octet-stream'],
        );
    }
}
