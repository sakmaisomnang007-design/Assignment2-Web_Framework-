<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    // we use the HasFactory becuase we want factory to work with model
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'topic',
        'message'

    ];
}
