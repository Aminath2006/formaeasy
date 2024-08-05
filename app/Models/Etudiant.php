<?php

namespace App\Models;

use App\Models\Certificat;
use App\Models\Comptabilite;
use App\Models\NoteEtudiant;
use App\Models\Souscription;
use OwenIt\Auditing\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Etudiant extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [

    ];

    public function souscription()
    {
        return $this->hasMany(Souscription::class, 'etudiants_id');
    }

    public function notes()
    {
        return $this->hasMany(NoteEtudiant::class);
    }

    public function comptabilite()
    {
        return $this->hasMany(Comptabilite::class,'etudiants_id');
    }

    public function formations()
    {
        return $this->hasManyThrough(Formation::class, Souscription::class, 'etudiant_id', 'id', 'id', 'formation_id');
    }
    public function certificats()
    {
        return $this->hasMany(Certificat::class);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'etudiant_id');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class, 'etudiants_id');
    }
}
