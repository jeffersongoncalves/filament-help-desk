@if ($downloadAttachments ?? false)
    <button
        type="button"
        wire:click="downloadAttachment('{{ $attachment->uuid }}')"
        wire:loading.attr="disabled"
        wire:target="downloadAttachment('{{ $attachment->uuid }}')"
        class="fi-hd-attachment-link"
    >
        <x-filament::icon icon="heroicon-o-paper-clip" class="fi-hd-attachment-icon" />
        {{ $attachment->file_name }}
        <span class="fi-hd-attachment-size">({{ $attachment->getFileSizeForHumans() }})</span>
    </button>
@else
    <a
        href="{{ isset($attachmentUrl) ? $attachmentUrl($attachment) : $attachment->getUrl() }}"
        target="_blank"
        class="fi-hd-attachment-link"
    >
        <x-filament::icon icon="heroicon-o-paper-clip" class="fi-hd-attachment-icon" />
        {{ $attachment->file_name }}
        <span class="fi-hd-attachment-size">({{ $attachment->getFileSizeForHumans() }})</span>
    </a>
@endif
