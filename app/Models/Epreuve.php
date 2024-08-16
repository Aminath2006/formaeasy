<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Epreuve extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function cours()
    {
        return $this->hasOneThrough(Cours::class, FormationModuleCours::class, 'id', 'id', 'formation_module_cours_id', 'cours_id');
    }

    public function formation_module_cours_personnels(){
        return $this->hasOne(FormationModuleCoursPersonnel::class, 'id', 'formation_module_cours_personnels_id');
    }

}
