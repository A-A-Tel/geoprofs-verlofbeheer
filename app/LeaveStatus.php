<?php

namespace App;

enum LeaveStatus: int
{
    case Created = 0;
    case Forwarded = 1;
    case Approved = 2;
    case Denied = 3;
}
