<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emargement extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function formation_module_cours()
    {
        return $this->belongsTo(FormationModuleCours::class, 'formation_module_cours_id');
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class, 'personnel_id');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class, 'emargements_id');
    }
}
