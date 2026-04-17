<?php

namespace App\Livewire\Admin\Learners;

use Livewire\Component;

class LoadAccessCodePage extends Component
{
    public function render()
    {
        return view('livewire.admin.learners.load-access-code-page')->layout('layouts.admin');
    }
}
