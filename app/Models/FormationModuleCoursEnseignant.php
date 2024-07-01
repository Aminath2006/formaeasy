<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormationModuleCoursEnseignant extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function formation() {
        return $this->belongsTo(Formation::class);
    }

    public function module(){
        return $this->belongsTo(Module::class);
    }

    public function cours(){
        return $this->belongsTo(Cours::class);
    }

    public function enseignant () {
        return $this->belongsTo(Enseignant::class);
    }
}
