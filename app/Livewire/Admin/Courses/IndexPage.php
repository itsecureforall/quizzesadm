<?php

namespace App\Livewire\Admin\Courses;

use App\Models\Course;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class IndexPage extends Component
{
    #[Url]
    public $search = '';

    use WithPagination;

    public $perPage = 100;
    public $vendors;
    public $filterByVendor = [];
    public $vendor = [];

    protected $listeners=[
        'refreshParent' => '$refresh',
    ];

    protected $queryString = [
        'search',
        'page' => ['as' => 'p', 'except' => ['', 1, 0]],
    ];

    #[Title('Liste des cours - Dashboard')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.courses.index-page',[
            'courses' => Course::distinct()
                ->select(
                    "courses.id",
                    "courses.title",
                    "courses.slug",
                    //"courses.uuid",
                    //"courses.acronym as acronym",
                    "courses.type",
                    "courses.status",
                    "courses.vendor_id",
                    'courses.accessibility_remote_classroom',
                    'courses.accessibility_classroom',
                    'courses.accessibility_on_company_premises',
                    'courses.accessibility_e_learning',

                    "vendors.slug_vendor",
                    "vendors.name_vendor as vendor",
                )
                ->join('vendors','vendors.id' ,'=','courses.vendor_id')
                ->when($this->filterByVendor,function ($query){
                    $query->whereIn('courses.vendor_id',$this->filterByVendor);
                })
                ->where('title','LIKE','%'.$this->search.'%')
                ->orderBy('vendors.name_vendor', 'DESC')
                //->get()
                ->paginate($this->perPage)
        ]);
    }
}
