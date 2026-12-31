<?php

namespace App\Http\Controllers;

class SystemDataController extends Controller
{
    public function index() {
        return inertia('system-data/index');
    }
}
