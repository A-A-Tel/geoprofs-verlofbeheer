<?php

use App\Action;
use App\Status;

function operation_redirect(
    string $route,
    Status $status,
    Action $action,
) {
    return redirect()->route($route)->with(['status' => $status->value, 'action' => $action->value]);
}
