<?php

namespace App\Livewire\Admin\Courses;

use App\Models\Course;
use App\Models\CourseSection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;

class AddCourseLessonPage extends Component
{
    public $course;

    public $showFormAddSection = false;
    public $showFormEditSection = false;
    #[Url]
    public $showListLessons = false;

    public $title_section = null;
    public $short_description_section = null;
    public $average_weight_section = 0;

    protected $listeners=[
        'refreshParent' => '$refresh',
        //'updateSortable' => 'loadUpdateSortable',
    ];

    protected $queryString = [
        'showListLessons' => ['as' => 's','except' => false],
    ];

    public function mount($uuid)
    {
        $this->course = Course::with([
            'vendor',
            'sections' => function ($query) { $query->orderBy('position'); },
            'sections.lessons'
        ])->findOrFail($uuid);

    }

    public function updateSortable($sortableIds)
    {
        foreach ($sortableIds as  $sort)
        {
            CourseSection::where('id',$sort['value'])->update(['position'=>$sort['order']]);
        }
        $this->dispatch('refreshParent');
    }

    public function clickEditSection($uuid)
    {
        $this->showFormEditSection = $uuid;
        $section = CourseSection::findOrFail($uuid);
        $this->title_section = $section->title;
        $this->short_description_section = $section->short_description;
        $this->average_weight_section = $section->average_weight;
    }

    public function clickShowLessons($position)
    {
        if ($this->showListLessons === $position)
        {
            $this->reset('showListLessons');
        }else{
            $this->showListLessons = $position;
        }
    }

    public function clickCancelEditSection()
    {
        $this->reset('showFormEditSection');
        $this->reset('title_section');
        $this->reset('short_description_section');
        $this->reset('average_weight_section');
        $this->dispatch('refreshParent');
    }

    public function addSection()
    {
        $validated = $this->validate([
            'title_section' => 'required|min:3',
            'short_description_section' => 'required|min:3',
            'average_weight_section' => 'required',
        ]);

        try {

            $section = new CourseSection([
                'title'=> $validated['title_section'],
                'short_description'=> $validated['short_description_section'],
                'position'=> $this->course->sections()->count() + 1,
                'average_weight'=> $validated['average_weight_section']
            ]);

            $this->course->sections()->save($section);

            $this->reset('title_section');
            $this->reset('short_description_section');
            $this->reset('average_weight_section');

            $this->dispatch('refreshParent');

            $this->dispatch('notify', [
                'type' => 'success',
                'title' => 'Success',
                'secondary' => 'Just now',
                'message' => 'Données enregistrées avec success',
                'icon' => 'bi-check-circle'
            ]);

            $this->showFormAddSection = false;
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

    public function editSection($uuid)
    {
        $validated = $this->validate([
            'title_section' => 'required|min:3',
            'short_description_section' => 'required|min:3',
            'average_weight_section' => 'required',
        ]);

        try {

            $section = CourseSection::findOrFail($uuid)->update([
                'title'=> $validated['title_section'],
                'short_description'=> $validated['short_description_section'],
                'average_weight'=> $validated['average_weight_section']
            ]);

            $this->reset('title_section');
            $this->reset('short_description_section');
            $this->reset('average_weight_section');

            $this->dispatch('refreshParent');

            $this->dispatch('notify', [
                'type' => 'success',
                'title' => 'Success',
                'secondary' => 'Just now',
                'message' => 'Données enregistrées avec success',
                'icon' => 'bi-check-circle'
            ]);

            $this->showFormAddSection = false;
            $this->showFormEditSection = false;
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

    public function deleteSection()
    {
        try {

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
        return view('livewire.admin.courses.add-course-lesson-page');
    }
}
