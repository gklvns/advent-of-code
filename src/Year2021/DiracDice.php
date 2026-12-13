<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class DiracDice extends Task
{
    private const int SPACES             = 10;
    private const int DETERMINISTIC_GOAL = 1000;
    private const int DIRAC_GOAL         = 21;
    private const int ROLLS              = 3;

    public static function day(): int
    {
        return 21;
    }

    protected static function parse(string $file): array
    {
        preg_match_all('/\d+$/m', File::contents($file), $matches);

        return array_map(intval(...), $matches[0]);
    }

    protected static function partOne(array $starts): int
    {
        [$first, $second] = $starts;

        $positions = [$first, $second];
        $scores    = [0, 0];
        $rolls     = 0;
        $player    = 0;

        while (true) {
            $movement = 3 * $rolls + 6;
            $rolls   += self::ROLLS;

            $positions[$player] = ($positions[$player] + $movement - 1) % self::SPACES + 1;
            $scores[$player]   += $positions[$player];

            if ($scores[$player] >= self::DETERMINISTIC_GOAL) {
                return $scores[1 - $player] * $rolls;
            }

            $player = 1 - $player;
        }
    }

    protected static function partTwo(array $starts): int
    {
        [$first, $second] = $starts;

        $outcomes = array_count_values(array_map(
            static fn (int $i): int => intdiv($i, 9) % 3 + intdiv($i, 3) % 3 + $i % 3 + self::ROLLS,
            range(0, 26),
        ));
        $cache    = [];

        return max(self::play($outcomes, $cache, $first, $second, 0, 0));
    }

    private static function play(array $outcomes, array &$cache, int $current, int $other, int $currentScore, int $otherScore): array
    {
        $key = "$current,$other,$currentScore,$otherScore";

        if (isset($cache[$key])) {
            return $cache[$key];
        }

        $wins = [0, 0];

        foreach ($outcomes as $total => $universes) {
            $position = ($current + $total - 1) % self::SPACES + 1;
            $score    = $currentScore + $position;

            if ($score >= self::DIRAC_GOAL) {
                $wins[0] += $universes;

                continue;
            }

            [$otherWins, $currentWins] = self::play($outcomes, $cache, $other, $position, $otherScore, $score);

            $wins[0] += $universes * $currentWins;
            $wins[1] += $universes * $otherWins;
        }

        return $cache[$key] = $wins;
    }
}
