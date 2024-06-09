<?php

namespace App\Models;

use App\Models\Module;
use App\Models\Souscription;
use OwenIt\Auditing\Auditable;
use App\Models\Formation_Categorie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Formation extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [];

    public function categories()
    {
        return $this->hasOne(Categorie::class);
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }
}
