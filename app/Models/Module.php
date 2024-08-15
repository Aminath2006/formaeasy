<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Module extends Model implements AuditableContract
{

    use HasFactory, Auditable;

    protected $guarded = [

    ];

    public function formations()
    {
        return $this->belongsToMany(Formation::class, 'formation_module')
            ->withPivot('id'); // To access formation_module_id
    }

    public function cours()
    {
        return $this->belongsToMany(Cours::class, 'formation_module_cours', 'formation_module_id', 'cours_id');
    }
    public function souscriptions()
    {
        return $this->hasMany(Souscription::class, 'formation_module_id');
    }

    public function formation_module()
    {
        return $this->hasMany(FormationModule::class, 'id');
    }

    public function etudiants()
    {
        return $this->hasManyThrough(Etudiant::class, FormationModuleCours::class, 'formation_id', 'id', 'id', 'etudiants_id');
    }

    public function payer_par_tranches()
    {
        return $this->belongsToMany(PayerParTranche::class);
    }

     public function ues()
    {
        return $this->hasManyThrough(UE::class, FormationModuleCoursUE::class, 'formation_module_cours_id', 'id', 'id', 'UE_id');
    }
}
