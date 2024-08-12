<?php
 
namespace App\Livewire;
use App\Models\product;
use Livewire\Component;
use App\Models\User;
use App\Models\TeamInvitation;
use Livewire\WithPagination;
class Counter extends Component
{
  use WithPagination;

  public $search = '';
  public $perPage = 8;
  public $admin = '';

  public function render()
  {
      $query = User::query();

      // Apply search filter if search term is provided
      if (!empty($this->search)) {
          $query->where(function ($q) {
              $q->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%');
          });
      }

      // Apply role filter if admin filter is set
      if ($this->admin !== '') {
          $query->where('role', $this->admin);
      }

      $users = $query->paginate($this->perPage);

      return view('livewire.counter', [
          'users' => $users,
      ]);
  }
}