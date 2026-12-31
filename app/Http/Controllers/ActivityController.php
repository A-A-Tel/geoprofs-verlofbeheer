<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\RoleLevel;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $activities = Activity::with(['causer.data', 'subject'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $activities->getCollection()->loadMorph('subject', [
            User::class => ['data'],
        ]);

        return inertia('activity/index', ['activities' => $activities]);
    }
}
