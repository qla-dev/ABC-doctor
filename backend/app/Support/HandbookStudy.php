<?php

namespace App\Support;

class HandbookStudy
{
    public const KINDS = ['multiple', 'truefalse', 'open', 'flashcards'];

    public const SET_SIZE = 10;

    public static function testPlan(?string $context): ?array
    {
        if (! preg_match('/^test-study:(quick|topic|exam|weak|custom):(any|field|topic|topics):([a-zA-Z0-9_-]+(?:,[a-zA-Z0-9_-]+)*):([mtof]{1,80})(?::([0-9]+(?:,[0-9]+){0,19}))?$/D', (string) $context, $match)
            || ($match[2] !== 'topics' && str_contains($match[3], ','))) {
            return null;
        }

        $map = ['m' => 'multiple', 't' => 'truefalse', 'o' => 'open', 'f' => 'flashcards'];

        return [
            'mode' => $match[1], 'scope' => $match[2], 'slug' => $match[3],
            'kinds' => array_map(fn ($code) => $map[$code], str_split($match[4])),
            'missed' => isset($match[5]) ? array_map('intval', explode(',', $match[5])) : [],
        ];
    }

    public static function fromContext(?string $context): ?array
    {
        if (preg_match('/^handbook-study:(multiple|truefalse|open|flashcards):([a-zA-Z0-9_-]+)$/D', (string) $context, $match)) {
            return [$match[1], $match[2]];
        }
        if (preg_match('/^handbook-quiz:([a-zA-Z0-9_-]+)$/D', (string) $context, $match)) {
            return ['multiple', $match[1]];
        }

        return null;
    }
}
