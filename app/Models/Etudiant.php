<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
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
        return $this->hasMany(Note::class);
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
}
