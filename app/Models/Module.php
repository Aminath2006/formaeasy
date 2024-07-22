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

    public function cours()
    {
        return $this->belongsToMany(Cours::class, 'module_cours');
    }

    public function formations()
    {
        return $this->belongsToMany(Formation::class);
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class, 'formation_module_id');
    }

    public function payer_par_tranches()
    {
        return $this->belongsToMany(PayerParTranche::class);
    }
}
