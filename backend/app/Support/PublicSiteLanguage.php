<?php

namespace App\Support;

final class PublicSiteLanguage
{
    public const ROUTES = ['bs' => 'ba', 'en' => 'en', 'de' => 'de'];

    public const NAMES = ['bs' => 'Bosanski', 'en' => 'English', 'de' => 'Deutsch'];

    public static function resolve(mixed $value): string
    {
        return match ($value) {
            'en' => 'en',
            'de' => 'de',
            default => 'bs',
        };
    }
}
