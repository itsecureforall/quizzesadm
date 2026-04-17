<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Quizze;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class ShowQuizPage extends Component
{
    public $quiz;

    public function mount($uuid)
    {
        $this->quiz = Quizze::findOrFail($uuid);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.show-quiz-page')->title(' - ADMSECUR');
    }
}
