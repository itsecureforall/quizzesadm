<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UsersPage extends Component
{
    #[Url]
    public $search = '';

    use WithPagination;

    public $perPage = 100;

    #[Title('Liste des utilisateurs - Dashboard')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.users-page');
    }
}
