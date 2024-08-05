<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailsEmploiDuTemps extends Model
{
    use HasFactory;
    protected $guarded = [

    ];

    public function jour()
    {
        return $this->belongsTo(Jours::class);
    }

    public function emploiDuTemps()
    {
        return $this->belongsTo(EmploiDuTemps::class);
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class,'cours_id');
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

}
