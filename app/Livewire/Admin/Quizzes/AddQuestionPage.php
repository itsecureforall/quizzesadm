<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\CourseLesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quizze;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class AddQuestionPage extends Component
{
    public $quiz;
    public $question;

    public $response = [];
    public $choice = [];

    public $responses = [];
    public $level = 'EASY';
    public $point = 1;
    public $type_answer = "MULTIPLE_CHOICE";
    public $justifications;

    public $responseErrors = [];
    public $answerBody = [];
    public $singleAnswer = [];
    public $answerCorrect;

    public $position;

    public $lessons;
    public $lesson;
    public $section;

    public function mount($uuid)
    {
        $this->quiz = Quizze::with(['course', 'course.sections', 'course.lessons'])->findOrFail($uuid);

        $this->lessons = collect();
        $this->section = $this->quiz->course_section_id;
        $this->lesson = $this->quiz->course_lesson_id;

        // Initialize each array with default structures/values
        for ($i = 0; $i < 4; $i++) {
            $responseId = uniqid();
            $this->answerBody[$responseId] = "";
            $this->singleAnswer[$responseId] = "";
        }
        $this->position = Question::where('quizze_id', $uuid)
                ->orderBy('created_at') // or any other field that determines the order
                ->pluck('id')->count() + 1;
    }

    public function updatedSection($value)
    {
        if ($value)
            $this->lessons = CourseLesson::where('course_section_id', $value)->get(); else{
            $this->reset('lessons');
        }
    }

    public function addResponse()
    {
        $responseId = uniqid();
        //$this->responses[] = $responseId;
        $this->answerBody[$responseId] = ''; // Initialiser également la partie contenu.
        $this->singleAnswer[$responseId] = ''; // Initialiser également la partie choix.
    }

    public function removeResponse($responseId)
    {
        unset($this->answerBody[$responseId]);
        unset($this->singleAnswer[$responseId]);
        $this->answerCorrect = $this->answerCorrect === $responseId ? null : $this->answerCorrect;
        $this->dispatch('name-updated',id:$responseId);
    }

    public function addQuestion($action)
    {
        $rules = [
            'justifications' => 'nullable',
            'section' => 'nullable',
            'lesson' => 'nullable',
            'question' => 'required|string',
            'type_answer' => 'required',
            'point' => 'required',
            'level' => 'required',
            'answerBody.*' => 'required|string',
            'answerBody' => 'required|array',
            'singleAnswer' => [ 'nullable',Rule::requiredIf($this->type_answer === 'MULTIPLE_CHOICE')],
            'answerCorrect' => [ 'nullable',Rule::requiredIf($this->type_answer === 'MULTIPLE_CHOICE')],
        ];
        $rules_state_desc = [];
        $rules_state_required = [
            'question'=>'Champs requis',
            'answerBody'=>'Le nombre minimum de réponses autorisé est 1',
            'singleAnswer'=>'Sélectionnez au moins une bonne réponse',
            'answerCorrect'=>'Sélectionnez la bonne réponse'
        ];

        foreach ($this->answerBody as $id => $content) {
            $rules["answerBody.$id"] = 'required';
            $rules_state_desc["answerBody.$id"] = '';
            $rules_state_required["answerBody.$id"] = 'Champs requis';
        }


        $validatedData = $this->validate($rules,$rules_state_required,$rules_state_desc);


        $question = Question::create([
            'quizze_id' => $this->quiz->id,
            'question' => $validatedData['question'],
            'point' => $validatedData['point'],
            'level' => $validatedData['level'],
            'type_answer' => $validatedData['type_answer'],
            'justifications' => $validatedData['justifications'],
            'course_section_id' => $this->quiz->course_section_id ? $this->quiz->course_section_id : $validatedData['section'],
            'course_lesson_id' => $this->quiz->course_lesson_id ? $this->quiz->course_lesson_id : $validatedData['lesson'],
        ]);

        foreach ($this->answerBody as $key => $value)
        {
            if ($this->type_answer === 'CHECK_BOX')
            {
                $option = new QuestionOption([
                    //'question_id',
                    'option' => $value,
                    'correct' => (bool)$this->singleAnswer[$key],
                ]);
            }else{
                $option = new QuestionOption([
                    //'question_id',
                    'option' => $value,
                    'correct' => $key === $this->answerCorrect ? true : false,
                ]);
            }

            $question->options()->save($option);

        }
        if ($action === 'addNew')
        {
            return redirect()->route('admin.quizzes.add.question', ['uuid'=>$this->quiz->id]);
        }elseif ($action === 'save')
        {
            return redirect()->route('admin.quizzes.manage.questions', ['uuid'=>$this->quiz->id]);
        }

    }


    #[Title('Ajouter une questions - Dashboard')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.add-question-page');
    }
}
