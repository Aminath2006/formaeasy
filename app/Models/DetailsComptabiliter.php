<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailsComptabiliter extends Model
{
    use HasFactory;
    protected $guarded = [

    ];

    public function comptabilite(){
        return $this->belongsTo(Comptabilite::class);
    }
}
