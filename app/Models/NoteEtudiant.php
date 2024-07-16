<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class NoteEtudiant extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [

    ];

    protected $table = "notesetudiants";
    public function etudiants()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
    public function formations()
    {
        return $this->belongsTo(Formation::class);
    }

    public function modules()
    {
        return $this->belongsTo(Module::class);
    }
    public function note__formules() {
        return $this->belongsTo(Note_Formule::class);
    }

    public function formation_module_cours_personnels(){
        return $this->belongsTo(FormationModuleCoursPersonnel::class);
    }
}
