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
    public function formations()
    {
        return $this->belongsTo(Formation::class,'formation_id');
    }


    public function modules()
    {
        return $this->belongsTo(Module::class,'module_id');
    }

    public function periode()
    {
        return $this->belongsTo(Plannification::class, 'plannification_id');
    }
}
