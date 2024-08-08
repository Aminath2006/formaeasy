<?php

namespace App\Observers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class InorUpObserver
{
    public function creating(Model $model)
    {
        if (Auth::check()) {
            $model->insert_by = Auth::id();
        }
    }

    public function updating(Model $model)
    {
        if (Auth::check()) {
            $model->update_by = Auth::id();
        }
    }
}
