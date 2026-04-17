<?php

namespace App\Livewire\Admin\Courses;

use App\Models\Course;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

class ShowCoursePage extends Component
{
    public $course;

    #[Url]
    public $selectedTab = 'overview';

    protected $queryString = [
        'search',
        'selectedTab' => ['as' => 'p'],
    ];

    public function clickSelectTab($tab)
    {
        $this->selectedTab = $tab;
    }

    public function mount($uuid)
    {
        $this->course = Course::with([
            'thumbnail',
            'tags',
            'vendor',
            'category',
            'creator',
            'sections' => function ($query) { $query->orderBy('position'); },
            'sections.lessons'
        ])->findOrFail($uuid);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.courses.show-course-page')->title($this->course->title.' - Dashboard');
    }
}
