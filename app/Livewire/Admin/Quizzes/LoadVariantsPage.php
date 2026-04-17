<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Question;
use App\Models\QuizConfig;
use App\Models\QuizConfigDetail;
use App\Models\QuizRandomQuestion;
use App\Models\Quizze;
use App\Rules\MaxQuestions;
use App\Rules\MaxQuestionsGenerate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

class LoadVariantsPage extends Component
{
    public $quiz;
    public $config;
    public $sections;
    public $genericNumber;
    public $randoms = [];
    public $min_number_generic;

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function mount($uuid)
    {

        $this->quiz = Quizze::with(['questions','questionsGeneric','course.sections.lessons','configs_manual'])->findOrFail($uuid);
        $this->sections = $this->quiz->course->sections()->exists() ? $this->quiz->course->sections()->get() : collect();
        $this->config = $this->quiz->config;

        $this->genericNumber = $this->quiz->questionsGeneric()->exists() ? $this->quiz->questionsGeneric()->count() : null;
        $this->min_number_generic = $this->quiz->random_number_generic_config ? $this->quiz->random_number_generic_config : 0;

        foreach ($this->sections as $key => $section)
        {
            if($this->quiz->questions()->where('course_section_id',$section->id)->count())
            {
                if (QuizRandomQuestion::where('quizze_id',$this->quiz->id)->where('course_section_id',$section->id)->exists())
                {
                    $this->randoms[$key] = (QuizRandomQuestion::where('quizze_id',$this->quiz->id)->where('course_section_id',$section->id)->firstOrFail())->number_questions_to_draw;
                }else{
                    $this->randoms[$key] = "";
                }
            }
        }

        //dd( $this->quiz);
    }

    public function selectConfigManual()
    {
        if ($this->config !== "MANUAL")
        {
            $this->config = "MANUAL";
        }else{
            $this->config = $this->quiz->last_config;
        }

        $this->quiz->update([
            'config'=>$this->config
        ]);
    }

    public function configVariants()
    {
        $rules = [
            'config' => 'required',
            'min_number_generic' => [
                'int',
                Rule::requiredIf($this->genericNumber),
                'min:0',
                'max:'.$this->genericNumber,
            ]
        ];
        $messages = [
            'min_number_generic.required' => 'Champs requis',
            'min_number_generic.min' => 'La valeur doit être un nombre compris entre 0 et '.$this->genericNumber,
            'min_number_generic.max' => 'La valeur doit être un nombre compris entre 0 et '.$this->genericNumber
        ];
        $attributes = [
            'min_number_generic' => 'Champ',
        ];

        if ($this->config === "RANDOM")
        {
            $rules = array_merge($rules,
                [
                    'randoms.*' => [
                        'required',
                    ],
                    'randoms' => [
                        new MaxQuestions($this->quiz->max_number_questions, $this->min_number_generic),
                        new MaxQuestionsGenerate($this->quiz->max_number_questions, $this->quiz->questions()->count()),
                        'required',
                        'array',
                        //'min:1',
                    ],
                ]);

            $messages = array_merge($messages,
                [
                    'randoms.*.required' => 'Champs requis',
                ]);

            $attributes = array_merge($attributes,
                [
                    'randoms.*' => 'Champ',
                ]);

            foreach ($this->sections as $key => $section) {
                if($this->quiz->questions()->where('course_section_id',$section->id)->count()){
                    //dd($section->questions()->count(),$key);
                    $rules["randoms.$key"] = [
                        'int',
                        'required',
                        'min:0',
                        'max:'.$section->questions()->count(),
                    ];
                    $messages["randoms.$key"] = [
                        //'required' => 'Champs requis',
                        'min' => 'La valeur doit être un nombre compris entre 0 et '.$section->questions()->count(),
                        'max' => 'La valeur doit être un nombre compris entre 0 et '.$section->questions()->count(),
                    ];
                    /*$attributes["randoms.$key"] = 'Champs '.$key;*/
                }

            }
        }

        $validatedData = $this->validate($rules,$messages,$attributes);

        try {
            if (QuizConfig::where('quizze_id',$this->quiz->id)->where('config',$this->config)->exists())
            {
                $quizConfig = QuizConfig::where('quizze_id',$this->quiz->id)->where('config',$this->config)->firstOrFail();

            }else{
                $quizConfig = QuizConfig::create([
                    'title'=> 'Lot_'.$this->config,
                    'quizze_id'=>$this->quiz->id,
                    'config'=>$this->config,
                ]);
            }

            if ($this->config === "RANDOM")
            {
                $this->quiz->questions_random()->delete();

                $this->quiz->update([
                    'config'=>$this->config,
                    'last_config'=>$this->config,
                    'random_number_generic_config'=> $this->min_number_generic,
                ]);

                $quizConfig->details()->delete();

                foreach ($this->sections as $key => $section)
                {
                    if ($this->quiz->questions()->where('course_section_id', $section->id)->count())
                    {
                        $random = new QuizRandomQuestion([
                            'course_section_id'=> $section->id,
                            'number_questions_to_draw'=> $this->randoms[$key],
                        ]);
                        $this->quiz->questions_random()->save($random);

                        if ($this->randoms[$key])
                        {
                            $randomquestions = Question::where('quizze_id', $this->quiz->id)->where('course_section_id',$section->id)->inRandomOrder()->take($this->randoms[$key])->get();
                            foreach ($randomquestions as $random)
                            {
                                $detail = new QuizConfigDetail([
                                    'question_id' => $random->id,
                                    'quizze_id' => $this->quiz->id,
                                ]);

                                $quizConfig->details()->save($detail);
                            }
                        }

                    }
                }

                if ($this->min_number_generic)
                {
                    $genericquestions = Question::where('quizze_id', $this->quiz->id)->where('course_section_id', '=', null)->inRandomOrder()->take($this->min_number_generic)->get();

                    foreach ($genericquestions as $random)
                    {
                        $detail = new QuizConfigDetail([
                            'question_id' => $random->id,
                            'quizze_id' => $this->quiz->id,
                        ]);

                        $quizConfig->details()->save($detail);
                    }
                }

                $this->dispatch('notify', [
                    'type' => 'success',
                    'title' => 'Success',
                    'secondary' => 'Just now',
                    'message' => 'Données enregistrées avec success',
                    'icon' => 'bi-check-circle'
                ]);
            }
            elseif ($this->config === "FIXED")
            {
                $this->quiz->update([
                    'config'=>$this->config,
                    'last_config'=>$this->config,
                ]);

                $this->dispatch('notify', [
                    'type' => 'success',
                    'title' => 'Success',
                    'secondary' => 'Just now',
                    'message' => 'Données enregistrées avec success',
                    'icon' => 'bi-check-circle'
                ]);
            }
            else
            {

            }

        }catch(Throwable $e){
            report($e);
            $this->dispatch('notify', [
                'type' => 'error',
                'title' => 'Error',
                'secondary' => 'Just now',
                'message' => 'Une erreur s’est produite lors de votre envoi. Veuillez réessayer plus tard. '.$e->getMessage(),
                'icon' => 'bi-check-circle'
            ]);
        }
    }

    #[Title('Quuizzes - ADMSECUR')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.quizzes.load-variants-page');
    }
}
