<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Validation\Rule;
class EditUserForm extends Component
{
    public $user;
    public $name;
    public $email;
    public $role;
    public $permissions;

    protected $rules = [
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|string',
        'permissions' => 'nullable|array',
    ];

    public function mount($userId)
    {
        $this->user = User::findOrFail($userId);
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->role = $this->user->role;
        $this->permissions = $this->user->permissions->pluck('id')->toArray();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $validatedData = $this->validate();

        $this->user->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'role' => $validatedData['role'],
        ]);

        // Update permissions (if applicable)

        session()->flash('message', 'User details updated successfully.');

        return redirect()->to('/users'); // Redirect to user list or another page
    }

    public function render()
    {
        return view('livewire.edit-user-form');
    }
}
