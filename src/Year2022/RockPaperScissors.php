<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class RockPaperScissors extends Task
{
    private const int OUTCOME_POINTS = 3;

    public static function run(string $file): void
    {
        $byShape   = 0;
        $byOutcome = 0;

        foreach (File::lines($file) as $line) {
            [$opponent, $response] = explode(' ', trim($line));

            $opponent = ord($opponent) - ord('A');
            $response = ord($response) - ord('X');

            $byShape   += $response + 1 + Math::mod($response - $opponent + 1, 3) * self::OUTCOME_POINTS;
            $byOutcome += $response * self::OUTCOME_POINTS + Math::mod($opponent + $response - 1, 3) + 1;
        }

        self::result($byShape);
        self::result($byOutcome);
    }

    public static function day(): int
    {
        return 2;
    }
}
