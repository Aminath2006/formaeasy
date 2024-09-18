<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function emargement()
    {
        return $this->belongsTo(Emargement::class, 'emargements_id');
    }
    public function personnel () {
        return $this->belongsTo(Personnel::class, 'personnel_id');
    }
}
