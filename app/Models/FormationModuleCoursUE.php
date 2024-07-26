<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormationModuleCoursUE extends Model
{
    use HasFactory;

    protected  $table = 'formation_module_cour_u_e_s';
    protected  $guarded = [

    ];

    public function formation_module_cours(){
        return $this->hasOne(FormationModuleCours::class);
    }
    public function UE(){
        return $this->hasOne(UE::class);
    }

}
