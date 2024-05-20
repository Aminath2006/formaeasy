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

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function comptabilites()
    {
        return $this->hasMany(Comptabilite::class);
    }

    public function certificats()
    {
        return $this->hasMany(Certificat::class);
    }
}
