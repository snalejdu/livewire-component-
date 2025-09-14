<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;

class Table extends Component
{
    public $users;

    public function mount()
    {
        // Get latest 20 users
          $this->users = User::orderBy('id', 'asc')->get();

    }

    public function render()
    {
        return view('livewire.users.table');
    }
}
