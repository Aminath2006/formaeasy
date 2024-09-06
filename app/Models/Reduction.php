<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reduction extends Model
{
    protected $table = 'reductions';
    protected $fillable = [
    'nom',
    'pourcentage',
    'description',
    'start_date',
    'end_date',
    'is_deleted',
    ];

    // Relation inverse avec Comptabilite
    public function comptabilites()
    {
        return $this->hasMany(Comptabilite::class);
    }
}
