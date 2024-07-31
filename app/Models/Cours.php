<?php

namespace App\Models;

use App\Models\Module;
use App\Models\Presence;
use App\Models\Personnel;
use App\Models\NoteEtudiant;
use OwenIt\Auditing\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Cours extends Model implements AuditableContract
{
    use HasFactory, Auditable;

    protected $guarded = [

    ];

    public function formationModules()
    {
        return $this->belongsToMany(FormationModule::class, 'formation_module_cours', 'cours_id', 'formation_module_id');
    }

      public function modules()
    {
        return $this->belongsToMany(Module::class, 'formation_module_cours', 'formation_module_id', 'cours_id');
    }

    public function enseignants()
    {
        return $this->belongsToMany(Personnel::class);
    }

    public function notes()
    {
        return $this->hasMany(NoteEtudiant::class);
    }

    public function presences()
    {
        return $this->hasMany(Presence::class);
    }

     public function ues()
    {
        return $this->hasManyThrough(UE::class, FormationModuleCoursUE::class, 'formation_module_cours_id', 'id', 'id', 'UE_id');
    }
}
