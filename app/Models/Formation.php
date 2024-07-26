<?php

namespace App\Models;

use App\Models\Module;
use App\Models\Ressource;
use App\Models\Souscription;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Formation extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [];

    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }

    public function formation_module()
    {
        return $this->hasMany(FormationModule::class);
    }
    public function ressources()
    {
        return $this->hasMany(Ressource::class);
    }

    public function emploi_du_temps()
    {
       return $this->hasMany(EmploiDuTemps::class);
    }

}
