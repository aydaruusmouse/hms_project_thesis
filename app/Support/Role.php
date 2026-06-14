<?php

namespace App\Support;

class Role
{
    public const RECEPTION = 'reception';

    public const LAB = 'lab';

    public const DOCTOR = 'doctor';

    public const ADMIN = 'admin';

    public static function labels(): array
    {
        return [
            self::RECEPTION => 'Reception',
            self::LAB => 'Laboratory',
            self::DOCTOR => 'Doctor',
            self::ADMIN => 'Administrator',
        ];
    }

    /** Roles allowed on a route (always includes admin). */
    public static function withAdmin(string ...$roles): string
    {
        return implode(',', array_unique([...$roles, self::ADMIN]));
    }
}
