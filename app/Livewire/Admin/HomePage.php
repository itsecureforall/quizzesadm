<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class HomePage extends Component
{
    #[Title('Dashboard - ADMSECUR')]
    //#[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.home-page')->layout('layouts.admin');
    }
}
