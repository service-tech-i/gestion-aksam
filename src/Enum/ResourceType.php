<?php

namespace App\Enum;

enum ResourceType: string
{
    case DOMAIN = 'DOMAIN';
    case HOSTING = 'HOSTING';
    case SUBSCRIPTION = 'SUBSCRIPTION';
}
