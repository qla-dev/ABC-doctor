<?php

namespace App\Support;

class HandbookStudy
{
    public const KINDS = ['multiple', 'truefalse', 'open', 'flashcards'];

    public const SET_SIZE = 10;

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
