<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class PortfolioCache
{
    public const KEY = 'portfolio:public:v2';

    public static function forget(): void
    {
        Cache::forget(self::KEY);
    }
}
