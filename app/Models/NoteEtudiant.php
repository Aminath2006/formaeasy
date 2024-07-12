<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class NoteEtudiant extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [

    ];

    protected $table = "notesetudiants";
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }

    public function note_formule() {
        return $this->belongsTo('Note_Formule');
    }
}
