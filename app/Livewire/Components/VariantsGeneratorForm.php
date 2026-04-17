<?php

namespace App\Livewire\Components;

use App\Models\CourseSection;
use App\Models\QuizConfig;
use App\Models\QuizConfigDetail;
use App\Models\Quizze;
use App\Rules\MaxQuestionsGenerate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class VariantsGeneratorForm extends Component
{
    public $titleModal='Générateur automatique de tests';
    public $eventModal='variants-generator';

    public $variantsNumber = 1;
    public $selectRandom = "on";
    public $quiz;

    #[On('variants-generator-modal')]
    public function showModal($uuid)
    {
        $this->reset();
        $this->resetErrorBag();
        $this->resetValidation();
        $this->dispatch('variants-generator-show');
        $this->quiz = Quizze::with(['questions'])->findOrFail($uuid);
        //$this->dispatch('sejnviurhnf');
    }

    #[On('variants-generator-save')]
    public function save()
    {
        $validated = $this->validate([
            'variantsNumber' => [
                'nullable',
                new MaxQuestionsGenerate($this->quiz->max_number_questions, $this->quiz->questions()->count())
            ],
        ]);

        try {
            $totalQuestions = $this->quiz->questions()->count();

            // Calculer le nombre de questions par lot
            $numberOfQuestionsPerLot = (int)($totalQuestions / $this->quiz->max_number_questions);


            // Récupérer toutes les questions dans un ordre aléatoire
            $questions = $this->quiz->questions()->inRandomOrder()->get();

            // Diviser les questions en lots
            $lots = [];
            $alphabet = range('A', 'Z');
            for ($i = 0; $i < $numberOfQuestionsPerLot; $i++) {
                $lotName = 'Lot_' . $alphabet[$i];
                $lots[$lotName] = $questions->slice($i * $this->quiz->max_number_questions, $this->quiz->max_number_questions);
            }

            // Créer les configurations de quiz et les détails associés
            foreach ($lots as $lotName => $questions) {

                // Vérifier si le lot existe déjà
                $existingLot = QuizConfig::where('quizze_id', $this->quiz->id)->where('title', $lotName)->exists();

                if (!$existingLot)
                {
                    $quizConfig = QuizConfig::create([
                        'quizze_id' => $this->quiz->id,
                        'title' => $lotName,
                        'config' => 'MANUAL',
                    ]);

                    foreach ($questions as $question) {
                        QuizConfigDetail::create([
                            'quiz_config_id' => $quizConfig->id,
                            'question_id' => $question->id,
                            'quizze_id' => $this->quiz->id,
                        ]);
                    }
                }

            }

            $this->reset();
            $this->dispatch('variants-generator-close');
            $this->dispatch('refreshParent');

            $this->dispatch('notify', [
                'type' => 'success',
                'title' => 'Success',
                'secondary' => 'Just now',
                'message' => 'Données enregistrées avec success',
                'icon' => 'bi-check-circle'
            ]);

        }catch(Throwable $e){
            report($e);
            $this->dispatch('notify', [
                'type' => 'error',
                'title' => 'Error',
                'secondary' => 'Just now',
                'message' => 'Une erreur s’est produite lors de votre envoi. Veuillez réessayer plus tard.'.$e->getMessage(),
                'icon' => 'bi-check-circle'
            ]);
        }


    }

    public function render()
    {
        return view('livewire.components.variants-generator-form');
    }
}
