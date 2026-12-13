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

    private static array $outcomes = [];
    private static array $cache    = [];

    public static function run(string $file): void
    {
        preg_match_all('/\d+$/m', File::contents($file), $matches);

        [$first, $second] = array_map(intval(...), $matches[0]);

        self::$cache    = [];
        self::$outcomes = array_count_values(
            array_map(
                static fn (int $i): int => intdiv($i, 9) % 3 + intdiv($i, 3) % 3 + $i % 3 + self::ROLLS,
                range(0, 26),
            ),
        );

        self::result(self::playDeterministic($first, $second));
        self::result(max(self::playDirac($first, $second, 0, 0)));
    }

    public static function day(): int
    {
        return 21;
    }

    private static function playDeterministic(int $first, int $second): int
    {
        $positions = [$first, $second];
        $scores    = [0, 0];
        $rolls     = 0;
        $player    = 0;

        while (true) {
            $movement = 3 * $rolls + 6;
            $rolls    += self::ROLLS;

            $positions[$player] = ($positions[$player] + $movement - 1) % self::SPACES + 1;
            $scores[$player]    += $positions[$player];

            if ($scores[$player] >= self::DETERMINISTIC_GOAL) {
                return $scores[1 - $player] * $rolls;
            }

            $player = 1 - $player;
        }
    }

    private static function playDirac(int $current, int $other, int $currentScore, int $otherScore): array
    {
        $key = "$current,$other,$currentScore,$otherScore";

        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $wins = [0, 0];

        foreach (self::$outcomes as $total => $universes) {
            $position = ($current + $total - 1) % self::SPACES + 1;
            $score    = $currentScore + $position;

            if ($score >= self::DIRAC_GOAL) {
                $wins[0] += $universes;

                continue;
            }

            [$otherWins, $currentWins] = self::playDirac($other, $position, $otherScore, $score);

            $wins[0] += $universes * $currentWins;
            $wins[1] += $universes * $otherWins;
        }

        return self::$cache[$key] = $wins;
    }
}
