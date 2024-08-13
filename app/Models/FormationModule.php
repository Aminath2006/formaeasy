<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormationModule extends Model
{
    use HasFactory;

    protected $table = 'formation_module';
    protected $guarded = [];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

     public function souscriptions()
    {
        return $this->hasMany(Souscription::class, 'formation_module_id');
    }

     public function cours()
    {
        return $this->hasMany(Cours::class, 'formation_module_id');
    }

    public function formationModuleCours () {
        return $this->hasMany(FormationModuleCours::class , 'formation_module_id');
    }


}
