<?php

namespace App\Livewire\Admin\Vendors;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class IndexPage extends Component
{
    #[Title('À propos de nous - ADMSECUR')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.vendors.index-page');
    }
}
