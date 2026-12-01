<?php

namespace App;

enum Action: string
{
    case Store = "store";
    case Update = "update";
    case Destroy = "destroy";
}
