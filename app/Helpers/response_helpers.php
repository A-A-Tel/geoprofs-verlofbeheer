<?php

use App\Action;
use App\Status;
use Illuminate\Http\RedirectResponse;

function operation_redirect(
    string $route,
    Status $status,
    Action $action,
    string ...$params
): RedirectResponse
{
    return redirect()->route($route, ['status' => $status->value, 'action' => $action->value]);
}
