<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Quizze;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Throwable;

class LoadTestInfoPage extends Component
{
    public $quiz;

    public function mount($uuid)
    {
        $this->quiz = Quizze::with(['questions','configs','questionsGeneric','course.sections.lessons'])->findOrFail($uuid);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.load-test-info-page')->title('');
    }
}
