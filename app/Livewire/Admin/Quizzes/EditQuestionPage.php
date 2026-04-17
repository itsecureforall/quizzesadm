<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\CourseLesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quizze;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

class EditQuestionPage extends Component
{
    public $question;
    public $quiz;
    public $question_essence;

    public $response = [];
    public $choice = [];

    public $responses = [];
    public $level = 'EASY';
    public $point = 1;
    public $type_answer = "MULTIPLE_CHOICE";
    public $justifications;

    public $answerBody = [];
    public $singleAnswer = [];
    public $answerCorrect;

    public $position;

    public $lessons;
    public $lesson;
    public $sections;
    public $section;


    public function mount($uuid)
    {
        // Load the question with all necessary relationships in one go
        $this->question = Question::with([
            'quiz.course.sections',
            'quiz.course.lessons',
            'options'
        ])->findOrFail($uuid);

        // Directly map the basic question properties
        $this->mapQuestionProperties();

        $this->sections = $this->question->quiz->course->sections()->exists() ? $this->question->quiz->course->sections()->get() : collect();

        // Conditional assignment based on $this->section
        $this->lessons = $this->section
            ? CourseLesson::where('course_section_id', $this->section)->get()
            : collect();

        // Handle options with a dedicated method to clean up the main mount method
        $this->handleOptions();

        // Efficiently find the position using only one query and avoiding fetching unnecessary data
        $this->position = Question::where('quizze_id', $this->question->quizze_id)
                ->orderBy('created_at') // or any other field that determines the order
                ->pluck('id')
                ->search($this->question->id) + 1;
    }

    private function mapQuestionProperties()
    {
        $this->question_essence = $this->question->question;
        $this->level = $this->question->level;
        $this->point = $this->question->point;
        $this->type_answer = $this->question->type_answer;
        $this->justifications = $this->question->justifications;
        $this->section = $this->question->course_section_id;
        $this->lesson = $this->question->course_lesson_id;
    }

    private function handleOptions()
    {
        foreach ($this->question->options as $option) {
            $responseId = uniqid();  // Generate a unique response ID
            $this->answerBody[$responseId] = $option->option;  // Store the option text

            // Set the value based on the type of answer
            if ($this->type_answer === 'CHECK_BOX') {
                $this->singleAnswer[$responseId] = (bool)$option->correct;
            } else {
                $this->singleAnswer[$responseId] = "";
                if ($option->correct) {
                    $this->answerCorrect = $responseId;  // Store the correct answer ID
                }
            }
        }
    }

    public function addResponse()
    {
        $responseId = uniqid();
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

    public function updatedSection($value)
    {
        if ($value)
            $this->lessons = CourseLesson::where('course_section_id', $value)->get(); else{
            $this->reset('lessons');
        }
    }

    public function editQuestion()
    {
        $rules = [
            'justifications' => 'nullable',
            'section' => 'nullable',
            'lesson' => 'nullable',
            'question_essence' => 'required|string',
            'type_answer' => 'required',
            'point' => 'required',
            'level' => 'required',
            'answerBody.*' => 'required|string',
            'answerBody' => 'required|array|min:1',
            'singleAnswer' => [ 'nullable',Rule::requiredIf($this->type_answer === 'MULTIPLE_CHOICE')],
            'answerCorrect' => [ 'nullable',Rule::requiredIf($this->type_answer === 'MULTIPLE_CHOICE')],
        ];
        $rules_state_desc = [];
        $rules_state_required = [
            'question_essence'=>'Champs requis',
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

        $this->question->update([
            'question' => $validatedData['question_essence'],
            'point' => $validatedData['point'],
            'level' => $validatedData['level'],
            'type_answer' => $validatedData['type_answer'],
            'justifications' => $validatedData['justifications'],
            'course_section_id' => $this->question->quiz->course_section_id ? $this->question->quiz->course_section_id : $validatedData['section'],
            'course_lesson_id' => $this->question->quiz->course_lesson_id ? $this->question->quiz->course_lesson_id : $validatedData['lesson'],
        ]);

        $this->question->options()->delete();



        foreach ($this->answerBody as $key => $value)
        {
            if ($this->type_answer === 'CHECK_BOX')
            {
                $option = new QuestionOption([
                    'option' => $value,
                    'correct' => (bool)$this->singleAnswer[$key],
                ]);
            }else{
                $option = new QuestionOption([
                    'option' => $value,
                    'correct' => $key === $this->answerCorrect ? true : false,
                ]);
            }

            $this->question->options()->save($option);

        }

        return redirect()->route('admin.quizzes.manage.questions', ['uuid'=>$this->question->quizze_id]);

    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.edit-question-page')->title('');
    }
}
