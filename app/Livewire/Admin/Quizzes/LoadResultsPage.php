<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Quizze;
use Livewire\Attributes\Layout;
use Livewire\Component;

class LoadResultsPage extends Component
{
    public $quiz;

    public function mount($uuid)
    {
        $this->quiz = Quizze::findOrFail($uuid);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.load-results-page')->title(' - ADMSECUR');
    }
}
