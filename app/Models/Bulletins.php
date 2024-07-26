<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bulletins extends Model
{
    use HasFactory;
    protected $guarded = [

    ];

    public function formations()
    {
        return $this->belongsTo(Formation::class);
    }

    public function plannifications()
    {
        return $this->belongsTo(Plannification::class);
    }

}
