<?php

namespace App\Livewire\Admin\Learners;

use Livewire\Component;

class EnrollStudentPage extends Component
{
    public function render()
    {
        return view('livewire.admin.learners.enroll-student-page')->layout('layouts.admin');
    }
}
