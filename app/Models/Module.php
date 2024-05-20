<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Module extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [

    ];

    public function formations()
    {
        return $this->belongsToMany(Formation::class);
    }

    public function cours()
    {
        return $this->hasManyThrough(Cours::class, Module_cours::class);
    }
}
