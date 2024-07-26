<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormationModuleCours extends Model
{
    use HasFactory;

    protected $table = 'formation_module_cours';

    protected $guarded = [];

    public function formation_module()
    {
        return $this->belongsTo(FormationModule::class, 'formation_module_id');
    }

    public function fichiers()
    {
        return $this->hasMany(Fichier::class);
    }

    public function cours(){
        return $this->belongsTo(Cours::class);
    }

    public function formation_module_cours_UE(){
        return $this->belongsTo(FormationModuleCoursUE::class);
    }
}
