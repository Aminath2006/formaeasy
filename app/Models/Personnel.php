<?php

namespace App\Models;

use App\Models\Cours;
use OwenIt\Auditing\Auditable;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Personnel extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [];
    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }

    /**
     * Scope a query to only include personnels without a user.
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithoutUser($query)
    {
        return $query->whereDoesntHave('user');
    }

    /**
     * Define the relationship with the User model.
     */
    public function user()
    {
        return $this->hasOne(User::class, 'personnel_id');
    }

    

    public function emargements()
    {
        return $this->hasMany(Emargement::class, 'personnels_id');
    }
}
