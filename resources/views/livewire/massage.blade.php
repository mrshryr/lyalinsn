<div wire:poll.keep-alive>
    <div>
        @foreach ($messages as $message)
            <p><strong>{{ $message->user->name }}:</strong> {{ $message->content }}</p>
        @endforeach
    </div>
    <div>
        <form wire:submit.prevent="sendMessage">
            <div>
                <input type="text" wire:model="content">
                @error('content') <span>{{ $message }}</span> @enderror
            </div>
            <button type="submit">Send</button>
        </form>
    </div>
   
</div>
