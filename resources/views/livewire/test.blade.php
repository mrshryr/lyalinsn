<div>
    
    <form wire:submit.prevent="addProduct">
        <div>
            <label for="name">Product Name</label>
            <input type="text" id="name" wire:model="email" placeholder="Enter product name">
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>

    </form>
</div>
