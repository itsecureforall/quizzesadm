<?php

namespace App\Livewire\Admin\Courses;

use App\Http\Traits\ImageSaveTrait;
use App\Models\Category;
use App\Models\Course;
use App\Models\Tag;
use App\Models\Vendor;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class EditCoursePage extends Component
{
    use WithFileUploads;
    use ImageSaveTrait;

    protected $uuid;

    public $vendors;
    public $categories;

    public $type;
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
    public $course;

    public function boot()
    {
        //$this->uuid = Str::uuid()->toString();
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


            'price_classroom' => 'nullable', //Rule::requiredIf($this->learner_accessibility === 'PAID' AND ($this->accessibility_remote_classroom || $this->accessibility_classroom || $this->accessibility_on_company_premises)),
            'price_e_learning' => 'nullable', //Rule::requiredIf($this->learner_accessibility === 'PAID' AND ($this->accessibility_remote_classroom || $this->accessibility_classroom || $this->accessibility_on_company_premises)),
            'old_price_classroom' => 'nullable',
            'old_price_e_learning' => 'nullable',

            'tagging' => 'array|exists:tags,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',

        ];

        return $rules;
    }

    public function mount($uuid)
    {
        $this->course = Course::findOrFail($uuid);

        $this->type = $this->course->type;
        $this->difficulty_level = $this->course->difficulty_level;
        $this->version = $this->course->version;

        $this->title = $this->course->title;
        $this->acronym = $this->course->acronym;
        $this->reference = $this->course->reference;
        $this->vendor = $this->course->vendor->id;
        $this->category = $this->course->category->id;

        $this->subtitle = $this->course->subtitle;
        $this->short_description = $this->course->short_description;
        $this->description = $this->course->description;
        $this->duration_days = $this->course->duration_days;
        $this->duration_hours = $this->course->duration_hours;
        $this->operational_objectives = $this->course->operational_objectives;
        $this->learning_objectives = $this->course->learning_objectives;
        $this->target_audience = $this->course->target_audience;
        $this->requirement = $this->course->requirement;
        $this->course_content = $this->course->course_content;

        $this->exam_name = $this->course->exam_name;
        $this->exam_code = $this->course->exam_code;
        $this->exam_description = $this->course->exam_description;
        $this->exam_price = $this->course->exam_price;
        $this->exam_number_question = $this->course->exam_number_question;
        $this->exam_duration = $this->course->exam_duration;

        $this->accessibility_remote_classroom  = (bool)$this->course->accessibility_remote_classroom;
        $this->accessibility_classroom = (bool)$this->course->accessibility_classroom;
        $this->accessibility_on_company_premises = (bool)$this->course->accessibility_on_company_premises;
        $this->accessibility_e_learning = (bool)$this->course->accessibility_e_learning;
        $this->learner_accessibility = $this->course->learner_accessibility;
        $this->price_with_exam = (bool)$this->course->price_with_exam;
        $this->show_price = (bool)$this->course->show_price;
        $this->price_classroom = $this->course->price_classroom;
        $this->old_price_classroom = $this->course->old_price_classroom;
        $this->price_e_learning = $this->course->price_e_learning;
        $this->old_price_e_learning = $this->course->old_price_e_learning;

        $this->tagging = $this->course->tags()->get()->pluck('id')->toArray();

        //$this->thumbnail = null;
        //$this->cover = null;
        $this->meta_title = $this->course->meta_title;
        $this->meta_keywords = $this->course->meta_keywords;
        $this->meta_description = $this->course->meta_description;

        //dd($this->tagging);
    }

    public function editCourse($action)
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

            // Exemple d'utilisation du trait pour télécharger un fichier
            if ($thumbnail) {
                $this->savePicture($thumbnail, 'course', $this->course, 'thumbnail', $this->course->title,'cloudinary');
            }

            if ($cover) {
                $this->savePicture($cover, 'course', $this->course, 'cover', $this->course->title);
            }

            $this->course->update($validated);

            if ($tagging)
            {
                $this->course->tags()->sync($tagging);
            }

            return redirect()->route('admin.courses.show.course', ['uuid'=>$this->course->id]);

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

    #[Title('Modifier cours - Dashboard')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.courses.edit-course-page');
    }
}
