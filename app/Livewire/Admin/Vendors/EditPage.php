<?php

namespace App\Livewire\Admin\Vendors;

use App\Models\Vendor;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class EditPage extends Component
{
    public function mount(Vendor $vendor)
    {

    }


    #[Title('À propos de nous - ADMSECUR')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.vendors.edit-page');
    }
}
