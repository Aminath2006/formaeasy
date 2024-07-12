<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jours extends Model
{
    use HasFactory;
    protected $guarded = [

    ];
    public function detailsEmploiDuTemps()
    {
        return $this->hasMany(DetailsEmploiDuTemps::class);
    }
}
