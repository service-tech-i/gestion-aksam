<?php

namespace App\Enum;

enum SubscriptionType: string
{
    case MOBILE = 'MOBILE';
    case WIFI = 'WIFI';
    case INTERNET = 'INTERNET';
}
