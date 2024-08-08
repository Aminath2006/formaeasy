<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonnelInfo extends Model
{
    // Indiquer le nom de la vue comme table
    protected $table = 'personnel_infos';

    // Indiquer que le modèle ne gère pas les timestamps
    public $timestamps = false;

    // Indiquer les colonnes disponibles en lecture seule
    protected $guarded = [
        
    ];
}
