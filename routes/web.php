<?php

use Illuminate\Support\Facades\Route;

//require_once __DIR__ . '/fortify.php';
//require_once __DIR__ . '/admin.php';


Route::group([
    'as'=>'web.',
    'middleware' =>
        [
            //'record_visits'
        ]
],function()
{



});
