<?php

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\TicketResource\Pages\ViewTicket as AdminViewTicket;
use JeffersonGoncalves\FilamentHelpDesk\Operator\Resources\TicketResource\Pages\ViewTicket as OperatorViewTicket;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\DepartmentFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\TicketFactory;
use JeffersonGoncalves\FilamentHelpDesk\Tests\Factories\UserFactory;
use JeffersonGoncalves\HelpDesk\Models\Ticket;
use JeffersonGoncalves\HelpDesk\Models\TicketAttachment;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Storage::fake('local');

    $this->staff = UserFactory::new()->create();
    $this->actingAs($this->staff);

    $department = DepartmentFactory::new()->create()->id;
    $ticket = fn (): Ticket => TicketFactory::new()->create([
        'department_id' => $department,
        'user_type' => $this->staff->getMorphClass(),
        'user_id' => UserFactory::new()->create()->id,
    ]);
    $this->ticket = $ticket();
    $this->other = $ticket();

    $this->attach = function (Ticket $ticket, string $name, ?int $commentId = null): TicketAttachment {
        Storage::disk('local')->put("help-desk/{$name}", "bytes of {$name}");

        return TicketAttachment::create([
            'ticket_id' => $ticket->id,
            'comment_id' => $commentId,
            'uploaded_by_type' => $this->staff->getMorphClass(),
            'uploaded_by_id' => $this->staff->id,
            'file_name' => $name,
            'file_path' => "help-desk/{$name}",
            'disk' => 'local',
            'mime_type' => 'application/pdf',
            'file_size' => 20,
        ]);
    };
});

it('gives staff every file on the page of a ticket, and no other', function (string $panel, string $page) {
    filament()->setCurrentPanel(filament()->getPanel($panel));

    $comment = fn (bool $internal) => $this->ticket->comments()->create([
        'author_type' => $this->staff->getMorphClass(),
        'author_id' => $this->staff->id,
        'body' => 'With a file',
        'type' => $internal ? 'note' : 'reply',
        'is_internal' => $internal,
    ]);
    $removed = $comment(false);
    $onTicket = ($this->attach)($this->ticket, 'ticket.pdf');
    $onNote = ($this->attach)($this->ticket, 'note.pdf', $comment(true)->id);
    $onRemoved = ($this->attach)($this->ticket, 'removed.pdf', $removed->id);
    $foreign = ($this->attach)($this->other, 'other.pdf');
    $removed->delete();

    $view = livewire($page, ['record' => $this->ticket->uuid])
        ->assertDontSeeHtml(Storage::disk('local')->url($onTicket->file_path));

    foreach ([$onTicket, $onNote] as $file) {
        $view->assertSeeHtml("downloadAttachment('{$file->uuid}')")
            ->call('downloadAttachment', $file->uuid)
            ->assertFileDownloaded($file->file_name, "bytes of {$file->file_name}");
    }

    foreach ([$foreign->uuid, $onRemoved->uuid, 'not-a-uuid'] as $refused) {
        livewire($page, ['record' => $this->ticket->uuid])
            ->call('downloadAttachment', $refused)
            ->assertNotFound();
    }

    // Access taken away while the page is open.
    Gate::policy(Ticket::class, StaffAttachmentDownloadPolicy::class);
    $view->call('downloadAttachment', $onTicket->uuid)->assertForbidden();
})->with([
    'admin' => ['admin', AdminViewTicket::class],
    'operator' => ['operator', OperatorViewTicket::class],
]);

it('says so when the file is gone, on a disk that throws too', function (bool $throws, int $size) {
    filament()->setCurrentPanel(filament()->getPanel('admin'));
    Storage::fake('local', ['throw' => $throws]);

    $file = ($this->attach)($this->ticket, 'ticket.pdf');
    $file->update(['file_size' => $size]);
    Storage::disk('local')->delete($file->file_path);

    livewire(AdminViewTicket::class, ['record' => $this->ticket->uuid])
        ->call('downloadAttachment', $file->uuid)
        ->assertNoFileDownloaded()
        ->assertNotified(__('filament-help-desk::filament-help-desk.notifications.attachment_unavailable'));
})->with([
    'a disk that does not throw' => false,
    'a disk that throws' => true,
])->with([
    'with a recorded size' => 20,
    'recorded as empty' => 0,
]);

it('still downloads a file that is empty itself', function () {
    filament()->setCurrentPanel(filament()->getPanel('admin'));

    $file = ($this->attach)($this->ticket, 'empty.txt');
    $file->update(['file_size' => 0]);
    Storage::disk('local')->put($file->file_path, '');

    livewire(AdminViewTicket::class, ['record' => $this->ticket->uuid])
        ->call('downloadAttachment', $file->uuid)
        ->assertFileDownloaded('empty.txt', '');
});

it('downloads a file whose name a header does not take', function () {
    filament()->setCurrentPanel(filament()->getPanel('admin'));

    $file = ($this->attach)($this->ticket, 'ticket.pdf');
    $file->update(['file_name' => 'juli/"août" 100%.pdf']);

    livewire(AdminViewTicket::class, ['record' => $this->ticket->uuid])
        ->call('downloadAttachment', $file->uuid)
        ->assertFileDownloaded('juli--août- 100%.pdf');
});

class StaffAttachmentDownloadPolicy
{
    public function viewAny(): bool
    {
        return true;
    }

    public function view(mixed $user, Ticket $ticket): bool
    {
        return false;
    }
}
