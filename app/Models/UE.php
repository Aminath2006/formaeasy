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

    public function formationModuleCours()
    {
        return $this->belongsToMany(FormationModuleCours::class, 'formation_module_cours_ue', 'UE_id', 'formation_module_cours_id');
    }

    public function formation_module()
    {
        return $this->belongsTo(FormationModule::class, 'formation_modules_id');
    }
    public function bulletin()
    {
        return  $this->belongsTo(Bulletins::class, 'bulletins_id');
    }
}
