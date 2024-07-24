<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plannification extends Model
{
    use HasFactory;

    protected $guarded = [

    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function sous_plannification()
    {
        return $this->hasMany(Plannification::class, 'sous_plannification_id');
    }
}
