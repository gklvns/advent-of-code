<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Lanternfish extends Task
{
    private const int SHORT_DAYS = 80;
    private const int LONG_DAYS  = 256;
    private const int CYCLE      = 7;
    private const int NEWBORN    = 9;

    public static function run(string $file): void
    {
        $timers = array_fill(0, self::NEWBORN, 0);

        foreach (explode(',', trim(File::contents($file))) as $timer) {
            $timers[(int) $timer]++;
        }

        self::result(self::simulate($timers, self::SHORT_DAYS));
        self::result(self::simulate($timers, self::LONG_DAYS));
    }

    public static function day(): int
    {
        return 6;
    }

    private static function simulate(array $timers, int $days): int
    {
        for ($day = 0; $day < $days; $day++) {
            $spawning = array_shift($timers);

            $timers[]                = $spawning;
            $timers[self::CYCLE - 1] += $spawning;
        }

        return array_sum($timers);
    }
}
