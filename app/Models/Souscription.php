<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Souscription extends Model
{
    use HasFactory;
    protected $guarded = [

    ];
    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class,  'etudiants_id');
    }

    public function modules()
    {
        return $this->belongsTo(Module::class);
    }

     public function module()
    {
        return $this->belongsTo(Module::class, 'modules_id');
    }

    public function comptabilite()
    {
        return $this->hasOne(Comptabilite::class);
    }
}
