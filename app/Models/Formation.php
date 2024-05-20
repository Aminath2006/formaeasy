<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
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
}
