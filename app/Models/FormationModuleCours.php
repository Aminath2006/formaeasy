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

    public function epreuves()
    {
        return $this->hasMany(Fichier::class);
    }

    public function cours(){
        return $this->belongsTo(Cours::class);
    }

    public function formation_module_cours_UE(){
        return $this->hasMany(FormationModuleCoursUE::class);
    }

    public function formation_module_cours_personnel(){
        return $this->hasMany(FormationModuleCoursPersonnel::class, 'form_mod_cours_id');
    }

    public function ues()
    {
        return $this->belongsToMany(UE::class, 'formation_module_cours_u_e_s', 'formation_module_cours_id', 'UE_id');
    }

    public function emargements()
    {
        return $this->hasMany(Emargement::class,  'formation_module_cours_id');
    }
}
