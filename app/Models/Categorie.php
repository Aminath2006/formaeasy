<?php

namespace App\Models;

use App\Models\Formation;
use OwenIt\Auditing\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Categorie extends Model implements AuditableContract
{
    use HasFactory, Auditable;

    protected $guarded = [];

    public function formations()
    {
        return $this->hasMany(Formation::class);
    }
}
