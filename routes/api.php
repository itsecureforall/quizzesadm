<?php

use App\Http\Controllers\API\RessourcesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/ressources/ADMSecurCatalogue.pdf',[RessourcesController::class, 'downloadBrochure'])->name('downloadBrochure');
Route::get('/ressources/images/{filename}', [RessourcesController::class, 'imageShow'])->name('images.show');
Route::get('/ressources/brochure/{brochure}',[RessourcesController::class, 'downloadCOurse'])->name('course.download.brochure');
//Route::get('/ressources/10CommandementsNumerique.pdf',[RessourcesController::class, 'firstRessource'])->name('firstRessource');
