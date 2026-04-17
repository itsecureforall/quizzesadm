<?php

use Illuminate\Support\Facades\Response;


function pictures($image, $collection_name, $base_path, $width = null, $height = null)
{
    $url = route('api.images.show', ['filename'=> $image,'f' => $base_path, 'c' => $collection_name, 'w' => $width, 'h'=> $height]);
    return $url;
}
