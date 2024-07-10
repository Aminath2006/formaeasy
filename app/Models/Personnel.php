<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Personnel extends Model implements AuditableContract
{
    use HasFactory, Auditable;
    protected $guarded = [

    ];
    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }


    /**
     * Scope a query to only include personnels without a user.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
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

}
