<?php

namespace App;

enum LeaveWindow: int
{
    case CurrentDay = 0;
    case SingleDay = 1;
    case MultiDay = 2;
}
