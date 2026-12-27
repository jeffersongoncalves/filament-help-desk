<?php

declare(strict_types=1);

namespace JeffersonGoncalves\FilamentHelpDesk\Concerns;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use JeffersonGoncalves\HelpDesk\Facades\HelpDesk;
use JeffersonGoncalves\HelpDesk\Models\Ticket;
use JeffersonGoncalves\HelpDesk\Models\TicketAttachment;
use League\Flysystem\FilesystemException;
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

    /**
     * Downloads a file of this ticket, or notifies when it cannot be read.
     */
    public function downloadAttachment(string $uuid): ?StreamedResponse
    {
        // The policy is asked on mount only: ask again, access may have been
        // withdrawn while the page was open.
        $this->authorizeAccess();

        abort_unless(Str::isUuid($uuid), 404);

        $ticket = $this->getTicket();

        /** @var TicketAttachment|null $attachment */
        $attachment = $ticket->attachments()
            ->where('uuid', $uuid)
            // The files of a removed comment are not on the page either.
            ->where(fn (Builder $query) => $query->whereNull('comment_id')->orWhereHas('comment'))
            ->first();

        abort_if($attachment === null, 404);

        try {
            $contents = HelpDesk::attachments()->contents($attachment, $ticket->uuid);

            // A disk that does not throw gives nothing back for a missing file.
            // A file that is empty itself is still there.
            $isMissing = $contents === ''
                && ($attachment->file_size > 0 || Storage::disk($attachment->disk)->missing($attachment->file_path));
        } catch (FilesystemException $exception) {
            report($exception);

            $this->notifyAttachmentUnavailable();

            return null;
        }

        if ($isMissing) {
            $this->notifyAttachmentUnavailable();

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

    private function notifyAttachmentUnavailable(): void
    {
        Notification::make()
            ->title(__('filament-help-desk::filament-help-desk.notifications.attachment_unavailable'))
            ->danger()
            ->send();
    }
}
