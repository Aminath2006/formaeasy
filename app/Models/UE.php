<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UE extends Model
{
    use HasFactory;
    protected  $table = 'u_e_s';
    protected  $guarded = [

    ];

    public function formation_module_cours_UE(){
        return $this->belongsTo(FormationModuleCoursUE::class);
    }
}
