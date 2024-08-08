<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coefficient extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function formation_module_cours()
    {
        return $this->belongsTo(FormationModuleCours::class, 'formation_module_cours_id', 'id');
    }
}
