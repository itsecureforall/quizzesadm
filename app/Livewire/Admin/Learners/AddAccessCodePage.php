<?php

namespace App\Livewire\Admin\Learners;

use Livewire\Component;

class AddAccessCodePage extends Component
{
    public function render()
    {
        return view('livewire.admin.learners.add-access-code-page')->layout('layouts.admin');
    }
}
