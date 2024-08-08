<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    protected $guarded = [
        
    ];

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }

    public function enseignants()
    {
        return $this->belongsToMany(Personnel::class, 'enseignants_classes', 'classe_id', 'enseignant_id');
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

}
