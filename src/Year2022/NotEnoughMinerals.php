<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class NotEnoughMinerals extends Task
{
    private const int SHORT_MINUTES = 24;
    private const int LONG_MINUTES  = 32;
    private const int LONG_LIMIT    = 3;

    private static int $best = 0;

    public static function run(string $file): void
    {
        preg_match_all('/\d+/', File::contents($file), $matches);

        $blueprints = array_chunk(array_map(intval(...), $matches[0]), 7);

        $quality = 0;

        foreach ($blueprints as $blueprint) {
            $quality += $blueprint[0] * self::maximumGeodes($blueprint, self::SHORT_MINUTES);
        }

        self::result($quality);

        self::result(
            array_product(
                array_map(
                    static fn (array $blueprint): int => self::maximumGeodes($blueprint, self::LONG_MINUTES),
                    array_slice($blueprints, 0, self::LONG_LIMIT),
                ),
            ),
        );
    }

    public static function day(): int
    {
        return 19;
    }

    private static function maximumGeodes(array $blueprint, int $minutes): int
    {
        [, $oreOre, $clayOre, $obsidianOre, $obsidianClay, $geodeOre, $geodeObsidian] = $blueprint;

        $costs = [
            [$oreOre, 0, 0],
            [$clayOre, 0, 0],
            [$obsidianOre, $obsidianClay, 0],
            [$geodeOre, 0, $geodeObsidian],
        ];

        $limits = [max($oreOre, $clayOre, $obsidianOre, $geodeOre), $obsidianClay, $geodeObsidian];

        self::$best = 0;
        self::search($costs, $limits, $minutes, [1, 0, 0, 0], [0, 0, 0, 0]);

        return self::$best;
    }

    private static function search(array $costs, array $limits, int $minutes, array $robots, array $stock): void
    {
        self::$best = max(self::$best, $stock[3] + $robots[3] * $minutes);

        if ($stock[3] + $robots[3] * $minutes + intdiv($minutes * ($minutes - 1), 2) <= self::$best) {
            return;
        }

        for ($type = 3; $type >= 0; $type--) {
            if ($type < 3 && $robots[$type] >= $limits[$type]) {
                continue;
            }

            $wait = 0;

            foreach ($costs[$type] as $resource => $cost) {
                if ($cost === 0 || $stock[$resource] >= $cost) {
                    continue;
                }

                if ($robots[$resource] === 0) {
                    continue 2;
                }

                $wait = max($wait, intdiv($cost - $stock[$resource] + $robots[$resource] - 1, $robots[$resource]));
            }

            $remaining = $minutes - $wait - 1;

            if ($remaining <= 0) {
                continue;
            }

            $nextStock = $stock;

            foreach ($nextStock as $resource => $amount) {
                $nextStock[$resource] = $amount + $robots[$resource] * ($wait + 1) - ($costs[$type][$resource] ?? 0);
            }

            $nextRobots        = $robots;
            $nextRobots[$type] = $robots[$type] + 1;

            self::search($costs, $limits, $remaining, $nextRobots, $nextStock);
        }
    }
}
