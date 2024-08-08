<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Critere_de_validation_formations extends Model
{
    use HasFactory;
    protected $guarded = [

    ];

    public function formations()
    {
        return $this->belongsTo(Formation::class);
    }
}
