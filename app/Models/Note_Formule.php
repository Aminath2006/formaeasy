<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note_Formule extends Model
{
    use HasFactory;

    protected $table = 'note__formules';
    protected $fillable = [
        'name', 'slug', 'formule'
    ];


}
