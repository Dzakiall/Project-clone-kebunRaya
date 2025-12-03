<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    protected $fillable = [
        'id_area',
        'name',
        'origin',
        'description',
        'image'
    ];
}
