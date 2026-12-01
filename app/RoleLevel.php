<?php

namespace App;

enum RoleLevel: int
{
    case Employee = 0;
    case Manager = 1;
    case DepartmentManager = 2;
    case OfficeManager = 3;
    case Administrator = 4;
}
