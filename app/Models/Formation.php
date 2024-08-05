<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Formation extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [];

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'formation_module')
            ->withPivot('id'); // To access formation_module_id
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }

    public function formation_module()
    {
        return $this->hasMany(FormationModule::class);
    }
    public function ressources()
    {
        return $this->hasMany(Ressource::class);
    }

    public function emploi_du_temps()
    {
       return $this->hasMany(EmploiDuTemps::class);
    }

    public function ues()
    {
        return $this->hasManyThrough(UE::class, FormationModuleCoursUE::class, 'formation_module_cours_id', 'id', 'id', 'UE_id');
    }

    public function etudiants()
    {
        return $this->hasManyThrough(Etudiant::class, FormationModuleCours::class, 'formation_id', 'id', 'id', 'etudiants_id');
    }

}
