<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation_Module_Cours extends Model
{
    use HasFactory;

    protected $table = 'formation_module_cours';

    protected $fillable = ['formation_id', 'module_id', 'cours_id'];

    public function formation() {
        return $this->belongsTo(Formation::class);
    }

    public function module(){
        return $this->belongsTo(Module::class);
    }

    public function cours(){
        return $this->belongsTo(Cours::class);
    }
}
