<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ressource extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'description', 'prix', 'type', 'formation_id'
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }
}
