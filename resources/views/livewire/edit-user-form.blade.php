<!-- resources/views/livewire/edit-user-form.blade.php -->

<div>
    @if (session()->has('message'))
        <div>{{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" wire:model="name">
            @error('name') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" wire:model="email">
            @error('email') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="role">Role:</label>
            <input type="text" id="role" wire:model="role">
            @error('role') <span>{{ $message }}</span> @enderror
        </div>

        <!-- Example for multiple checkboxes for permissions -->
        <div>
            <label>Permissions:</label><br>
            @foreach ($allPermissions as $permission)
                <label>
                    <input type="checkbox" wire:model="permissions" value="{{ $permission->id }}"> {{ $permission->name }}
                </label><br>
            @endforeach
        </div>

        <button type="submit">Save</button>
    </form>
</div>
