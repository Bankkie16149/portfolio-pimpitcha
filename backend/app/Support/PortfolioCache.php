<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class PortfolioCache
{
    public const KEY = 'portfolio:public:v2';
    public const BRANDING_KEY = 'portfolio:branding:v1';

    public static function forget(): void
    {
        Cache::forget(self::KEY);
        Cache::forget(self::BRANDING_KEY);
    }
}
