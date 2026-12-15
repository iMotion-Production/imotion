<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Figures for the provider dashboard. Orders are not built yet, so the real figures are all zero.
 * On a local test PC only, made-up figures fill the layout, and the page says so.
 */
class ProviderStats
{
    public const RANGES = ['last_month' => 'Last month', 'this_month' => 'This month', 'last_7_days' => 'Last 7 days'];

    public static function isExample(): bool
    {
        return app()->isLocal();
    }

    /** @return array{key: string, from: CarbonImmutable, to: CarbonImmutable} */
    public static function range(mixed $key): array
    {
        $key = is_string($key) && isset(self::RANGES[$key]) ? $key : 'last_month';
        $today = CarbonImmutable::now('Asia/Kuala_Lumpur')->startOfDay();
        [$from, $to] = match ($key) {
            'this_month' => [$today->startOfMonth(), $today],
            'last_7_days' => [$today->subDays(6), $today],
            default => [$today->startOfMonth()->subMonth(), $today->startOfMonth()->subDay()],
        };

        return compact('key', 'from', 'to');
    }

    /** @return list<array{date: CarbonImmutable, orders: int}> */
    public static function daily(array $range): array
    {
        $days = (int) $range['from']->diffInDays($range['to']) + 1;
        $shape = [6, 12, 6, 15, 11, 27, 16, 20, 3];
        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $orders = 0;
            if (self::isExample()) {
                $at = $days > 1 ? $i / ($days - 1) * (count($shape) - 1) : 0;
                $low = (int) floor($at);
                $high = min($low + 1, count($shape) - 1);
                $mix = (1 - cos(($at - $low) * M_PI)) / 2;
                $orders = (int) round($shape[$low] * (1 - $mix) + $shape[$high] * $mix);
            }
            $out[] = ['date' => $range['from']->addDays($i), 'orders' => $orders];
        }

        return $out;
    }

    /** @return list<array{label: string, value: string, icon: string, tone: string}> */
    public static function cards(array $range): array
    {
        $example = self::isExample();
        $count =fn (int $made) => number_format($example ? $made : 0);
        $card = fn (string $label, string $value, string $icon, string $tone) => compact('label', 'value', 'icon', 'tone');

        return [
            $card('New quote requests', $count(14), 'user', 'green'),
            $card('Active orders', $count(9), 'user-clock', 'purple'),
            $card('Orders to accept', $count(3), 'user-clock', 'sky'),
            $card('Late orders', $count(1), 'user-clock', 'amber'),
        ];
    }

    /**
     * Geometry for the area chart, in a 1000 x 300 box.
     *
     * @return array{line: string, area: string, ticks: list<int>, points: list<array{x: float, y: float, date: string, orders: int}>, total: int}
     */
    public static function chart(array $range): array
    {
        $daily = self::daily($range);
        $max = max(array_column($daily, 'orders') ?: [0]);
        $step = 1;
        foreach ([1, 2, 5, 10, 20, 50, 100, 200, 500, 1000, 2000, 5000] as $nice) {
            $step = $nice;
            if ($nice * 6 >= $max) {
                break;
            }
        }
        $top = $step * 6;

        $n = count($daily);
        $xy = [];
        $points = [];
        foreach ($daily as $i => $day) {
            $x = round($n > 1 ? $i / ($n - 1) * 1000 : 500, 2);
            $y = round(300 - $day['orders'] / $top * 300, 2);
            $xy[] = [$x, $y];
            $points[] = ['x' => $x / 10, 'y' => $y / 3, 'date' => $day['date']->format('M j'), 'orders' => $day['orders']];
        }

        // Catmull-Rom curve through the points, kept inside the box.
        $clamp = fn (float $v) => round(min(300, max(0, $v)), 2);
        $line = 'M'.$xy[0][0].' '.$xy[0][1];
        for ($i = 0; $i < $n - 1; $i++) {
            [$p0, $p1, $p2, $p3] = [$xy[max(0, $i - 1)], $xy[$i], $xy[$i + 1], $xy[min($n - 1, $i + 2)]];
            $line .= ' C'.round($p1[0] + ($p2[0] - $p0[0]) / 6, 2).' '.$clamp($p1[1] + ($p2[1] - $p0[1]) / 6)
                .' '.round($p2[0] - ($p3[0] - $p1[0]) / 6, 2).' '.$clamp($p2[1] - ($p3[1] - $p1[1]) / 6)
                .' '.$p2[0].' '.$p2[1];
        }

        return [
            'line' => $line,
            'area' => $line.' L'.$xy[$n - 1][0].' 300 L'.$xy[0][0].' 300 Z',
            'ticks' => array_map(fn (int $i) => $step * $i, range(6, 0)),
            'points' => $points,
            'total' => array_sum(array_column($daily, 'orders')),
        ];
    }
}
