<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fichier extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function formation_module_cours_personnels()
    {
        return $this->belongsTo(FormationModuleCoursPersonnel::class);
    }


}
