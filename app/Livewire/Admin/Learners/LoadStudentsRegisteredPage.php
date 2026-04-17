<?php

namespace App\Livewire\Admin\Learners;

use Livewire\Component;

class LoadStudentsRegisteredPage extends Component
{
    public function render()
    {
        return view('livewire.admin.learners.load-students-registered-page')->layout('layouts.admin');
    }
}
