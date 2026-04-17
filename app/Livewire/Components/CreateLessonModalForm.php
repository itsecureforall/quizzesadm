<?php

namespace App\Livewire\Components;

use App\Models\CourseLesson;
use App\Models\CourseSection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class CreateLessonModalForm extends Component
{
    public $titleModal='Create Lesson';
    public $eventModal='create-lesson';

    public $title_lesson = null;
    public $learner_accessibility_lesson = 'PAID';
    public $position_lesson = null;
    public $lesson_type_lesson = 'TEXT';
    public $video_file_path_lesson = null;
    public $image_file_path_lesson = null;
    public $pdf_file_path_lesson = null;
    public $audio_file_path_lesson = null;
    public $youtube_video_id_lesson = null;

    public $after_day_lesson = null;
    public $unlock_date_lesson = null;

    public $number_lesson = null;
    public $content_lesson = null;
    public $ressource_lesson = null;
    public $duration_lesson = null;
    public $section;

    public $accessibilitys = [
        'FREE'=>'FREE',
        'PAID'=>'PAID',
    ];

    public $types = [
        'UPLOAD_VIDEO'=>'VIDEO',
        //'YOUTUBE'=>'YOUTUBE',
        'TEXT'=>'TEXT',
        //'IMAGE'=>'IMAGE',
        'PDF'=>'PDF',
        //'AUDIO'=>'AUDIO',
        'RESSOURCE'=>'RESSOURCE',
    ];

    #[On('create-lesson-modal')]
    public function showModal($uuid)
    {
        $this->reset();
        $this->resetErrorBag();
        $this->resetValidation();
        $this->section = CourseSection::with(['course', 'lessons'])->findOrFail($uuid);
        $this->dispatch('create-lesson-show');
        $this->dispatch('sejnviurhnf');
    }

    #[On('create-lesson-save')]
    public function save()
    {
        $validated = $this->validate([
            'learner_accessibility_lesson' => 'required|string:FREE,PAID',
            'title_lesson' => 'required|min:3',
            'lesson_type_lesson' => 'required|string:UPLOAD_VIDEO,YOUTUBE,TEXT,IMAGE,PDF,AUDIO,RESSOURCE',
            'content_lesson' => [ 'nullable',Rule::requiredIf($this->lesson_type_lesson === 'TEXT')],
        ]);

        try {

            CourseLesson::create([
                'course_id' => $this->section->course->id,
                'course_section_id' => $this->section->id,
                'title' => $validated['title_lesson'],
                'position' => $this->section->lessons()->count() + 1,
                'lesson_type' => $validated['lesson_type_lesson'],
                'content' => $validated['content_lesson'] ? $validated['content_lesson'] : null,
            ]);

            $this->reset();
            $this->dispatch('create-lesson-close');
            $this->dispatch('refreshParent');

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

    public function render()
    {
        return view('livewire.components.create-lesson-modal-form');
    }
}
