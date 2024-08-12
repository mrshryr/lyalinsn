<div>
    <form wire:submit.prevent="sendMessage">
        <input type="text" wire:model="newMessage">
        <button type="submit">Send</button>
    </form>
    @error('newMessage') <span>{{ $message }}</span> @enderror
</div>
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Your head content -->
</head>
<body>
    <div id="app">
        {{-- Render the Chat component --}}
        @livewire('massage')
    </div>
    
    @livewireScripts
</body>
</html>

</div>
