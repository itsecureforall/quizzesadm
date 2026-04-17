<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Quizze;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class ManageQuestionsPage extends Component
{
    public $quiz;

    public function mount($uuid)
    {
        $this->quiz = Quizze::with(['questions', 'questions.options', 'questions.section'])->findOrFail($uuid);
        //dd($this->quiz);
    }


    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.manage-questions-page')->title(' - ADMSECUR');
    }
}
