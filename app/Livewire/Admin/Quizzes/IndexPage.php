<?php

namespace App\Livewire\Admin\Quizzes;

use App\Models\Quizze;
use App\Models\Vendor;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class IndexPage extends Component
{
    public $search = '';
    public $isOpen = false;
    public $vendors;
    public $filterByVendor = [];
    public $filterByTypeQuiz = [];
    public $quizzes;
    public $filterByStatus = null;

    public $lesson_id, $title, $type, $description, $pass_mark, $unit, $max_number_questions, $duration, $config, $course_id, $course_section_id, $course_lesson_id, $status;

    protected $queryString = [
        'search',
        //'page' => ['as' => 'p', 'except' => ['', 1, 0]],
    ];

    public function clickSelectTab($value = null)
    {
        $this->filterByStatus = $value;
        //dd($value);
    }



    public function mount($course = null)
    {
        $this->vendors = Vendor::all();
    }
    protected $rules = [
        'title' => 'required|string|max:255',
        'type' => 'required|string',
        'description' => 'nullable|string|max:1000',
        'pass_mark' => 'required|integer',
        'unit' => 'required|string',
        'max_number_questions' => 'required|integer',
        'duration' => 'required',
        'config' => 'required|string',
        'course_id' => 'required|integer',
        'course_section_id' => 'nullable|integer',
        'course_lesson_id' => 'nullable|integer',
        'status' => 'required|boolean',
    ];

    #[Title('Quuizzes - ADMSECUR')]
    #[Layout('layouts.admin')]
    public function render()
    {
        $this->quizzes = Quizze::with(['course','vendor'])
            ->when($this->filterByVendor, function ($query) {
                return $query->whereHas('course', function ($query) {
                    $query->where('vendor_id', $this->filterByVendor);
                });
            })
            ->when($this->filterByTypeQuiz, function ($queryTypeQuiz) {
                return $queryTypeQuiz->whereIn('type', $this->filterByTypeQuiz);
            })
            ->when($this->filterByStatus, function ($queryStatus) {
                return $queryStatus->orWhere('status', $this->filterByStatus);
            })
            ->where('title','LIKE','%'.$this->search.'%')
            ->get();
        return view('livewire.admin.quizzes.index-page');
    }
}
