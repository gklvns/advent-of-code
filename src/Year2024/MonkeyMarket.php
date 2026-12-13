<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MonkeyMarket extends Task
{
    private const int STEPS  = 2000;
    private const int MODULO = 16777216;
    private const int SPAN   = 19;

    public static function day(): int
    {
        return 22;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), File::lines($file));
    }

    protected static function partOne(array $secrets): int
    {
        return self::simulate($secrets)[0];
    }

    protected static function partTwo(array $secrets): int
    {
        return self::simulate($secrets)[1];
    }

    private static function simulate(array $secrets): array
    {
        $sum     = 0;
        $totals  = [];
        $mask    = self::MODULO - 1;
        $windows = self::SPAN ** 3;

        foreach ($secrets as $secret) {
            $seen   = [];
            $window = 0;
            $price  = $secret % 10;

            for ($step = 1; $step <= self::STEPS; $step++) {
                $secret = (($secret << 6) ^ $secret) & $mask;
                $secret = (($secret >> 5) ^ $secret) & $mask;
                $secret = (($secret << 11) ^ $secret) & $mask;

                $next   = $secret % 10;
                $window = ($window % $windows) * self::SPAN + $next - $price + 9;
                $price  = $next;

                if ($step >= 4 && !isset($seen[$window])) {
                    $seen[$window]   = true;
                    $totals[$window] = ($totals[$window] ?? 0) + $price;
                }
            }

            $sum += $secret;
        }

        return [$sum, $totals === [] ? 0 : max($totals)];
    }
}
