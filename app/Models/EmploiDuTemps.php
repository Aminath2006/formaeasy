<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    use HasFactory;
    protected $guarded = [

    ];

    public function details()
    {
        return $this->hasMany(DetailsEmploiDuTemps::class);
    }
    public function formation_module()
    {
        return $this->belongsTo(FormationModule::class, 'formation_module_id');
    }

    public function periode()
    {
        return $this->belongsTo(Plannification::class, 'plannification_id');
    }
}
