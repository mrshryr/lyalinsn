@php
    use GalleryJsonMedia\JsonMedia\Contracts\HasMedia;
    /** @var HasMedia $record */
    $record = $getRecord();
    $mediaCollection = $record->getMedia($getName()); // Get media collection
    $mediaCount = $mediaCollection->count(); // Count media items
@endphp

<div class="flex gap-x-1 items-center max-w-max">
    @if($record && !$record->hasDocuments($getName()))
        @if(!$hasAvatars())
            {{ $record->getFirstMedia($getName())?->withImageProperties($getThumbWidth(), $getThumbHeight()) }}
        @else
            <div class="flex -space-x-3 p-2 overflow-hidden" style="max-height: {{ $getThumbHeight()+16 }}px">
                @foreach($mediaCollection->take($getMaxAvatars()) as $media)
                    <img class="inline-block rounded-full ring-2 ring-white object-cover" src="{{ $media->getCropUrl($getThumbWidth(), $getThumbHeight()) }}"
                         alt="{{ $media->getCustomProperty('alt') }}" width="{{ $getThumbWidth() }}"
                         height="{{ $getThumbHeight() }}"
                         loading="lazy"
                    />
                @endforeach
            </div>
            @if(($nb = ($mediaCount - $mediaCollection->take($getMaxAvatars())->count())) > 0)
                <x-filament::badge color="info" size="xs">+ {{ $nb }}</x-filament::badge>
            @endif
        @endif
    @endif
</div>
