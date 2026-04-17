<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\DownloadCatalogue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Throwable;

class RessourcesController extends Controller
{
    protected $directory = 'ressources/';
    protected $directoryRoot = 'app/ressources/';

    // Méthode magique pour gérer les appels de méthodes non définies
    public function __call($method, $parameters)
    {
        return response()->json(['error' => "La méthode '{$method}' n'existe pas sur ce contrôleur"], 400);
    }

    public function downloadBrochure(Request $request)
    {
        if (Storage::disk('local')->exists($this->directory.'CATALOGUE_ADMSECUR_2023_protect.pdf')){

            $headers = ['Content-Type: application/pdf'];

            $newName = 'ADMSECUR_Catalogue_'.date("Y").'.pdf';

            if (Session::has('cookieID'))
            {
                if (DownloadCatalogue::where('tracker_cookie_id', Session::get('cookieID'))->exists())
                {
                    /*$count = DownloadCatalogue::where('tracker_cookie_id', Session::get('cookieID'))->first();
                    $count->count = $count->count + 1;
                    $count->save();*/
                }
                else
                {
                    DownloadCatalogue::create([
                        'tracker_cookie_id' => Session::get('cookieID'),
                        'count'=> 1,
                    ]);
                }
            }
            return response()->download(storage_path($this->directoryRoot.'CATALOGUE_ADMSECUR_2023_protect.pdf'), $newName, $headers);
        }
    }

    public function downloadCourse(Request $request, $brochure)
    {
        try {
            $course = Course::where('brochure',$brochure)->firstOrFail();

            if (Storage::disk('local')->exists($this->directory.$brochure)){

                $headers = ['Content-Type: application/pdf'];

                $newName = 'ADMSecur_brochure_'.$course->acronym.'_v1_'.date("Y").'.pdf';

                return response()->download(storage_path($this->directoryRoot.$brochure), $newName, $headers);
            }

        }catch(Throwable $e){
            report($e);
            return response()->json(['error' => 'NOT FOUND'], 404);
        }

    }

    public function imageShow(Request $request, $filename)
    {
        //dd($request, $request->has('f'));
        $path = $request->input('f').'/'.$request->input('c').'/'.$filename;

        if (!Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $file = Storage::disk('local')->get($path);
        $type = Storage::disk('local')->mimeType($path);

        return response($file, 200)->header("Content-Type", $type);

    }
}
