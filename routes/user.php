<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        //'prefix'=>'keepitsafe',
        //'as'=>'admin.',
        'middleware' =>
            [
                'auth',
                //'authorisedBrowser',
                //'tracker'
            ]

    ]
    ,function(){
    //Route::get('/',\App\Livewire\Admin\HomePage::class)->name('home');

});
