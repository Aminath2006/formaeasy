<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Presence extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiants_id');
    }

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class, 'personnels_id');
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class, 'cours_id');
    }
    public function formationModuleCours()
    {
        return $this->belongsTo(FormationModuleCours::class);
    }
}
