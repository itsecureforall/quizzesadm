<?php

namespace App\Livewire\Admin\Learners;

use Livewire\Component;

class LoadStudentPage extends Component
{
    public function render()
    {
        return view('livewire.admin.learners.load-students-page')->layout('layouts.admin');
    }
}
