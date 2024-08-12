<div>
    <form wire:submit="save"> 
        <input type="text" wire:model="title">
 
        <input type="text" wire:model="content">
     
        <button type="submit"  wire:loading.attr="disabled">
            Submit
            <span wire:loading>
                Loading...
            </span></button>
    </form>
    <div>
        @foreach ($posts as $post)
            <div wire:key="{{ $post->id }}">
                <h1>{{ $post->title }}</h1>
                <span>{{ $post->content }}</span>
     
                <button wire:click="delete({{ $post->id }})">Delete</button> 
            </div>
        @endforeach
    </div>
</div>
