<?php

namespace App\Support;

class HmsCodeGenerator
{
    public static function next(string $prefix, string $modelClass): string
    {
        $count = $modelClass::query()->count() + 1;
        $date = now()->format('Ymd');

        return sprintf('%s-%s-%04d', $prefix, $date, $count);
    }
}
