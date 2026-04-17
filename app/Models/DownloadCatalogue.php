<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DownloadCatalogue extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracker_cookie_id',
        'count',
    ];
}
