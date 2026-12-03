<?php

use App\Action;
use App\Status;
use Illuminate\Http\RedirectResponse;

/**
 * @param  array<string, string>  $custom
 */
function operation_redirect(
    string $route,
    Status $status,
    Action $action,
    array $custom = []
): RedirectResponse {
    return redirect()->route(
        $route,
        array_merge([
            'status' => $status->value,
            'action' => $action->value,
        ], $custom)
    );
}
