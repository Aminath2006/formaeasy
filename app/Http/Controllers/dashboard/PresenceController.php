<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Module;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PresenceController extends Controller
{
    public function index () {
        $modules = Module::all();
        return view('dashboard.presence.index', compact('modules'));
    }
}
