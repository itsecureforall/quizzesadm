<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Course;
use App\Models\Quizze;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

class LoadBasicSettingsPage extends Component
{
    public $quiz;
    public $title;
    public $section = null;
    public $course = null;
    public $level;
    public $type;
    public $description;
    public $visibility;
    public int $max_grade;
    public int $passing_grade;
    public $unit;
    public int $max_number_questions;
    public $length_of_quiz = null;
    public $config;
    public $courses;
    public $sections;

    public function mount($uuid)
    {
        $this->quiz = Quizze::findOrFail($uuid);
        $this->courses = Course::all();
        $this->sections = collect();
        $this->title = $this->quiz->title ;
        $this->section = $this->quiz->course_section_id ;
        $this->course = $this->quiz->course_id ;
        $this->level = $this->quiz->level ;
        $this->type = $this->quiz->type ;
        $this->description = $this->quiz->description ;
        $this->visibility = $this->quiz->visibility ;
        $this->max_grade = $this->quiz->max_grade ;
        $this->passing_grade = $this->quiz->passing_grade ;
        $this->unit = $this->quiz->unit ;
        $this->max_number_questions = $this->quiz->max_number_questions ;
        $this->length_of_quiz = $this->quiz->length_of_quiz ;
        $this->config = $this->quiz->config ;
    }

    public function saveParams()
    {
        $validated = $this->validate([
            'course' => 'required',
            'title' => 'required|min:3',
            'level' => 'required',
            'type' => 'required',
            'description' => 'required',
            'visibility' => 'required',
            'max_grade' => 'required',
            'unit' => 'required',
            'passing_grade' => 'required',
            'max_number_questions' => 'nullable',
            'length_of_quiz' => 'nullable',
            'config' => 'required',/**/
            'section' => [ 'nullable',Rule::requiredIf($this->type === 'EVALUATION')],
        ]);

        try {
            // Renommez 'course' en 'course_id' si présent dans le tableau validé
            if (array_key_exists('course', $validated)) {
                $validated['course_id'] = $validated['course'];
                unset($validated['course']);  // Supprimez l'ancienne clé pour éviter les confusions
            }

            // Renommez 'section' en 'category_id' si présent dans le tableau validé
            if (array_key_exists('section', $validated)) {
                $validated['course_section_id'] = $validated['section'];
                unset($validated['section']);  // Supprimez l'ancienne clé pour éviter les confusions
            }

            $this->quiz->update($validated);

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

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.load-basic-settings-page')->title(' - ADMSECUR');
    }
}
