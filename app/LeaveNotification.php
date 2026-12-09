<?php

namespace App;

enum LeaveNotification: int
{
    case Created = 1;
    case Forwarded = 2;
    case Approved = 3;
    case Denied = 4;
}
