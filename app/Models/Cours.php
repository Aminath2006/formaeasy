<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Cours extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [

    ];

    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }

    public function enseignants()
    {
        return $this->belongsToMany(Enseignant::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function presences()
    {
        return $this->hasMany(Presence::class);
    }
}
