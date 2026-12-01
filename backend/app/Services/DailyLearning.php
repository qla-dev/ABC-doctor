<?php

namespace App\Services;

use Carbon\CarbonImmutable;

class DailyLearning
{
    public const XP_GOAL = 20;

    public static function today(): CarbonImmutable
    {
        return CarbonImmutable::today('Europe/Sarajevo');
    }

    public static function ordinal(CarbonImmutable $day): int
    {
        return intdiv(CarbonImmutable::parse($day->toDateString(), 'UTC')->timestamp, 86400);
    }

    public static function summarize(array $xp, iterable $completed, CarbonImmutable $today): array
    {
        $qualified = [];
        $todayOrdinal = self::ordinal($today);
        foreach ($completed as $date) {
            $ordinal = self::ordinal(CarbonImmutable::parse($date, 'Europe/Sarajevo'));
            if ($ordinal <= $todayOrdinal && ($xp[$ordinal] ?? 0) >= self::XP_GOAL) {
                $qualified[$ordinal] = true;
            }
        }

        $days = array_keys($qualified);
        sort($days);
        $last = null;
        $run = $best = 0;
        foreach ($days as $day) {
            $run = $last === $day - 1 ? $run + 1 : 1;
            $best = max($best, $run);
            $last = $day;
        }

        $total = array_sum($xp);
        $level = 1;
        $carry = $total;
        while ($carry >= $level * 100) {
            $carry -= $level * 100;
            $level++;
        }

        return [
            'xp_goal' => self::XP_GOAL,
            'today_xp' => $xp[$todayOrdinal] ?? 0,
            'xp' => $total,
            'level' => $level,
            'streak' => $last !== null && $last >= $todayOrdinal - 1 ? $run : 0,
            'best_streak' => $best,
            'streak_days' => $days,
            'week' => array_map(fn (int $day) => [
                'day' => $day, 'active' => isset($qualified[$day]), 'today' => $day === $todayOrdinal,
            ], range($todayOrdinal - 6, $todayOrdinal)),
        ];
    }
}
