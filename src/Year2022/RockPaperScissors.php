<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class RockPaperScissors extends Task
{
    private const int OUTCOME_POINTS = 3;

    public static function day(): int
    {
        return 2;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                [$opponent, $response] = explode(' ', trim($line));

                return [ord($opponent) - ord('A'), ord($response) - ord('X')];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $rounds): int
    {
        return array_sum(
            array_map(
                static fn (array $round): int => $round[1] + 1 + Math::mod($round[1] - $round[0] + 1, 3) * self::OUTCOME_POINTS,
                $rounds,
            ),
        );
    }

    protected static function partTwo(array $rounds): int
    {
        return array_sum(
            array_map(
                static fn (array $round): int => $round[1] * self::OUTCOME_POINTS + Math::mod($round[0] + $round[1] - 1, 3) + 1,
                $rounds,
            ),
        );
    }
}
