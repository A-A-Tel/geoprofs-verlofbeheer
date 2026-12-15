<?php

namespace App\Http\Middleware;

use App\Services\LeaveService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{

    public function __construct(private readonly LeaveService $leaveService)
    {

    }
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = auth()->user();

        $auth = $user == null ? null : [
            'user' => $user->data,
            'role' => $user->role->withParents(),
            'settings' => $user->setting,
            'pending_leaves' => $this->leaveService->pendingFor($user)->count()
        ];

        return array_merge(parent::share($request), [
            ...parent::share($request),
            'auth' => $auth,
        ]);
    }
}
