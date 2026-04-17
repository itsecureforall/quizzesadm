<?php

namespace App\Livewire\Admin\Vendors;

use App\Models\Vendor;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class AddPage extends Component
{
    use WithFileUploads;

    public $vendor = null;
    public $id_vendor = null;

    public $body = 'vefhuwrhfguiwr';
    public $name_vendor = null;
    public $short_description_vendor = null;
    public $description_vendor = null;
    public $url_vendor = null;
    public $type_partnership_vendor = "Formations";
    public $level_partnership_vendor = null;
    public $image_vendor = null;
    public $new_image = null;
    public $brochure_vendor = null;
    public $is_active_vendor = false;

    protected $listeners = ['updateSelectedOption'];

    public function updateSelectedOption($option)
    {
        $this->selectedOption = $option;
    }

    public function hydrate()
    {
        $this->dispatch('data_change_event');
    }


    public function storeOrUpdate()
    {
        noty()->closeWith(['click', 'button'])->addSuccess('Merci pour votre message. Nous vous recontacterons dans les plus brefs délais.');
        //dd($this->description_vendor, $this->type_partnership_vendor);

        /*$this->validate([
            'new_image'                => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url_vendor'                    => 'required|min:3|max:500',
            'short_description_vendor'      => 'required|min:3|max:1000',
            'description_vendor'            => 'required|min:3|max:1000',
            'name_vendor'                   => 'required|min:3|max:10000|unique:vendors,name_vendor,'. $this->id_vendor,
        ],
            [
                'new_image.required' => '',
                //'name_vendor.unique' => '',
            ],
            [
                'new_image'=> 'image vendor',
                //'name_vendor'=> 'Nom vendor',
            ]
        );*/



        try{

            //dd($this->description_vendor);
            //$image = $this->uploadImage($this->new_image);
            /*Vendor::create([
                'name_vendor'=> ucfirst($this->name_vendor),
                'description_vendor'=> $this->description_vendor,
                'short_description_vendor'=> $this->short_description_vendor,
                'url_vendor'=> $this->url_vendor,
                'type_partnership_vendor'=> $this->type_partnership_vendor,
                //'image_vendor'=> $image,
            ]);*/


            noty()->closeWith(['click', 'button'])->addSuccess('Merci pour votre message. Nous vous recontacterons dans les plus brefs délais.');

        }catch(Throwable $e){
            report($e);
            noty()->closeWith(['click', 'button'])->addError('Une erreur s’est produite lors de votre envoi. Veuillez réessayer plus tard.'.$e->getMessage());
        }
    }

    /*public function uploadImage($image)
    {
        if ($image){

            $image_name = Str::slug($this->name_vendor).'.'.$image->getClientOriginalExtension();

            //$image->storeOnCloudinaryAs('pictures', $image_name);

            return $image->storeAs($image_name);
        }else{
            if ($this->image_vendor){
                return $this->image_vendor;
            }else{
                return null;
            }
        }
    }*/

    #[Title('Ajouter un vendor - Dashboard')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.vendors.add-page');
    }
}
