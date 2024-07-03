<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Comptabilite extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [

    ];
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function detailsComptabilite (){
        return $this->hasMany(DetailsComptabiliter::class);
    }

    public function souscription()
    {
        return $this->belongsTo(Souscription::class, 'souscriptions_id');
    }


}
