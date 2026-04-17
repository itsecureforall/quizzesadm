<?php

namespace App\Livewire\Admin\Courses;

use App\Http\Traits\ImageSaveTrait;
use App\Models\Category;
use App\Models\Course;
use App\Models\Tag;
use App\Models\Vendor;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\RequiredIf;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class AddCoursePage extends Component
{
    use WithFileUploads;
    use ImageSaveTrait;

    protected $uuid;

    public $currentStep = 1;

    protected $queryString = [
        'wizardStep' => ['as' => 'step'],
    ];

    public $vendors;
    public $categories;

    public $type = null;
    public $difficulty_level;
    public $version;

    public $title;
    public $acronym;
    public $reference;
    public $vendor;
    public $category;

    public $subtitle;
    public $short_description;
    public $description;
    public $duration_days;
    public $duration_hours;
    public $operational_objectives;
    public $learning_objectives;
    public $target_audience;
    public $requirement;
    public $course_content;
    public $exam_name;
    public $exam_code;
    public $exam_description;
    public $exam_price;
    public $exam_number_question;
    public $exam_duration;
    public $accessibility_remote_classroom = false;
    public $accessibility_classroom = false;
    public $accessibility_on_company_premises = false;
    public $accessibility_e_learning = false;
    public $learner_accessibility;
    public $price_with_exam = false;
    public $show_price = false;
    public $price_classroom;
    public $old_price_classroom;
    public $price_e_learning;
    public $old_price_e_learning;

    public $tags;
    public $tagging = [];

    public $thumbnail = null;
    public $cover = null;
    public $meta_title = null;
    public $meta_keywords = null;
    public $meta_description = null;

    public function boot()
    {
        $this->vendors = Vendor::all();
        $this->categories = Category::all();
        $this->tags = Tag::all();
    }

    public function rules()
    {
        $rules = [
            'learner_accessibility' => 'required|string:FREE,PAID',

            'type' => 'required',
            'difficulty_level' => 'required',
            'version' => 'nullable',
            'vendor' => 'required',
            'category' => 'nullable',
            'title' => 'required',
            'reference' => 'required',

            'subtitle' => 'nullable',
            'short_description' => 'nullable',
            'description' => 'required',
            'operational_objectives' => 'required',
            'learning_objectives' => 'required',
            'target_audience' => 'required',
            'requirement' => 'required',
            'course_content' => 'required',

            'acronym' => 'nullable',
            'duration_days' => 'required',
            'duration_hours' => 'nullable',

            'accessibility_remote_classroom' => 'nullable',
            'accessibility_classroom' => 'nullable',
            'accessibility_on_company_premises' => 'nullable',
            'accessibility_e_learning' => 'nullable',

            'price_with_exam' => 'nullable',
            'show_price' => 'nullable',

            'meta_title' => 'required|string',
           'meta_description' => 'required|string',
            'meta_keywords' => 'required|string',

           'exam_name' => [ 'nullable'],
           'exam_description' => [ 'nullable'],
           'exam_code' => [ 'nullable',Rule::requiredIf($this->type === 'CERTIFICATE')],
           'exam_number_question' => Rule::requiredIf($this->type === 'CERTIFICATE'),
           'exam_duration' => Rule::requiredIf($this->type === 'CERTIFICATE'),


           'price_classroom' => Rule::requiredIf($this->learner_accessibility === 'PAID' AND ($this->accessibility_remote_classroom || $this->accessibility_classroom || $this->accessibility_on_company_premises)),
           'price_e_learning' => Rule::requiredIf($this->learner_accessibility === 'PAID' AND ($this->accessibility_remote_classroom || $this->accessibility_classroom || $this->accessibility_on_company_premises)),
           'old_price_classroom' => 'nullable',
           'old_price_e_learning' => 'nullable',

            'tagging' => 'array|exists:tags,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',

        ];

        return $rules;
    }

    public function createCourse($action)
    {
        if ($action === 'cancel')
        {
            return redirect()->route('admin.courses.index');
        }

        $validated = $this->validate();

        try {

            $tagging = $validated['tagging'] ? $validated['tagging'] : [];
            $thumbnail = $validated['thumbnail'] ? $validated['thumbnail'] : null;
            $cover = $validated['cover'] ? $validated['cover'] : null;

            // Renommez 'vendor' en 'vendor_id' si présent dans le tableau validé
            if (array_key_exists('vendor', $validated)) {
                $validated['vendor_id'] = $validated['vendor'];
                unset($validated['vendor']);  // Supprimez l'ancienne clé pour éviter les confusions
            }

            // Renommez 'category' en 'category_id' si présent dans le tableau validé
            if (array_key_exists('category', $validated)) {
                $validated['category_id'] = $validated['category'];
                unset($validated['category']);  // Supprimez l'ancienne clé pour éviter les confusions
            }
            unset($validated['tagging']);
            unset($validated['thumbnail']);
            unset($validated['cover']);
            //dd($validated,$thumbnail,$tagging);

            $course = Course::create($validated);

            // Exemple d'utilisation du trait pour télécharger un fichier
            if ($thumbnail) {
                $this->savePicture($thumbnail, 'course', $course, 'thumbnail', $course->title, 'cloudinary');
            }

            if ($cover) {
                $this->savePicture($cover, 'course', $course, 'cover', $course->title);
            }

            if ($tagging)
            {
                $course->tags()->sync($tagging);
            }

            if ($action === 'draft')
            {
                return redirect()->route('admin.courses.show.course', ['uuid'=>$course->id]);
            }elseif ($action === 'save')
            {
                return redirect()->route('admin.courses.add.lesson', ['uuid'=>$course->id]);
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

    #[Title('Ajouter un cours - Dashboard')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.courses.add-course-page');
    }
}
