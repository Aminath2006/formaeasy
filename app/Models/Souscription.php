<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Souscription extends Model
{
    use HasFactory;
    protected $guarded = [

    ];
    public function formation_module()
    {
        return $this->belongsTo(FormationModule::class, 'formation_module_id');
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class,  'etudiants_id');
    }


    public function comptabilite()
    {
        return $this->hasOne(Comptabilite::class,'souscriptions_id');
    }
}
