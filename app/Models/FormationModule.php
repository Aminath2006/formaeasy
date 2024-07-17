<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormationModule extends Model
{
    use HasFactory;
    public $table = 'formation_module';
    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
