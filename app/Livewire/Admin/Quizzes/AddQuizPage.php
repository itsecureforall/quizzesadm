<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Quizze;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\RequiredIf;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

class AddQuizPage extends Component
{
    public $courses;
    public $sections = [];
    public $section = null;
    public $course = null;
    public $title = null;
    public $level = 'MIXTE';
    public $type = 'TEST';
    public $description;
    public $visibility = 'PRIVATE';
    public int $max_grade;
    public int $passing_grade;
    public $unit = 'POINT';
    public int $max_number_questions;
    public $length_of_quiz = null;
    public $config = 'AUTO';

    public function mount()
    {
        $this->courses = Course::all();
        $this->sections = collect();
    }

    public function updatedCourse($value)
    {
        if ($value)
            $this->sections = CourseSection::where('course_id', $value)->get(); else{
            $this->reset('sections');
        }
    }

    public function createQuiz($action)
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
            //'config' => 'required',/**/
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

            $quiz = Quizze::create($validated);

            if ($action === 'draft')
            {
                return redirect()->route('admin.quizzes.show.quiz', ['uuid'=>$quiz->id]);
            }elseif ($action === 'save')
            {
                return redirect()->route('admin.quizzes.manage.questions', ['uuid'=>$quiz->id]);
            }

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

    #[Title('Ajouter un quiz - Dashboard')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.add-quiz-page');
    }
}
