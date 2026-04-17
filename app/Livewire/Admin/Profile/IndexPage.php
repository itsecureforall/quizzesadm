<?php

namespace App\Livewire\Admin\Profile;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

class IndexPage extends Component
{
    public $tab = 'profile';
    public $old_password = null;
    public $new_password = null;
    public $confirm_password = null;

    public $countries;
    public $firstname;
    public $lastname;
    public $poste;

    public $phone;
    public $address1;
    public $address2;
    public $country;
    public $zipcode;
    public $city;
    public $username;
    public $active = null;

    protected $queryString = [
        'tab',
    ];

    public function changePassword()
    {
        $validatedData = $this->validate([
            'old_password' => ['required',
                'max:255',
                'string',
                function ($attribute, $value, $fail) {
                    if (!Hash::check($value, Auth::user()->password)) {
                        //dd(Hash::check($value, Auth::user()->password));
                        $fail('L\'ancien mot de passe ne correspond pas');
                    }
                },
            ],
            'new_password'          => [
                //Rule::requiredIf($request->confirm_password != null),
                'required',
                function ($attribute, $value, $fail) {
                    if ($this->new_password === $this->old_password) {
                        $fail('Choisir un mot de passe différent de l\'ancien');
                    }
                },
                function ($attribute, $value, $fail) {
                    $uppercase = preg_match('@[A-Z]@', $this->new_password );
                    $lowercase = preg_match('@[a-z]@', $this->new_password );
                    $number    = preg_match('@[0-9]@', $this->new_password );
                    $specialChars = preg_match('@[^\w]@', $this->new_password );

                    if ($this->new_password === $this->confirm_password) {
                        if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($this->new_password) < 7){
                            $fail('Le mot de passe doit comporter au moins 7 caractères et doit inclure au moins une lettre majuscule, un chiffre et un caractère spécial.');
                        }
                    }
                },
                function ($attribute, $value, $fail) {
                    if ($this->new_password != $this->confirm_password) {
                        $fail('Les mots de passe ne correspondent pas');
                    }
                },

            ],
            'confirm_password'      => [
                'required'
                //Rule::requiredIf($request->new_password != null),
            ],
        ],
            [
            ]
        );
        try {
            Auth::user()->forceFill([
                'password' => Hash::make($this->new_password),
            ])->save();

            Auth::logout();
            Session::flush();

            return redirect()->route('get.admin.login');
        }catch(Throwable $e){
            report($e);
        }


    }

    public function updateProfile()
    {
        $validatedData = $this->validate([
            'lastname'      => [
                'required'
            ],
            'firstname'      => [
                'required'
            ],
            'poste'      => [
                'required'
            ],
        ],
            [
            ]
        );

        try {
            Auth::user()->forceFill([
                'name' => $this->firstname.' '.$this->lastname,
                'lastname' => $this->lastname,
                'firstname' => $this->firstname,
                'poste' => $this->poste,
            ])->save();

            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=> "Mise à jour effectuée"
            ]);

        }catch(Throwable $e){
            report($e);
        }



    }

    public function mount(Request $request)
    {
        $this->firstname = Auth::user()->firstname;
        $this->lastname = Auth::user()->lastname;
        $this->poste = Auth::user()->poste;

        $list_tab = array('profile','security','notification','messages');
        if($request->exists('action'))
        {
            $this->tab = in_array($request->get('action'), $list_tab) ? $request->get('action') : null;
        }
    }

    public function setTab($tab)
    {
        $this->tab = $tab;
    }

    #[Title('Profil - ADMSECUR')]
    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.profile.index-page');
    }
}
