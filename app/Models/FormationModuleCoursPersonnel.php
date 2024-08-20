<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormationModuleCoursPersonnel extends Model
{
    use HasFactory;

    protected $table = 'formation_module_cours_personnels';
    protected $guarded = [];

    public function formation_module_cours() {
        return $this->belongsTo(FormationModuleCours::class,'form_mod_cours_id');
    }

    public function personnel () {
        return $this->belongsTo(Personnel::class, 'personnels_id');
    }

}
