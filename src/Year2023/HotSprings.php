<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HotSprings extends Task
{
    private const int FOLDS = 5;

    public static function run(string $file): void
    {
        $short = 0;
        $long  = 0;

        foreach (File::lines($file) as $line) {
            [$springs, $groups] = explode(' ', trim($line));

            $groups = array_map(intval(...), explode(',', $groups));

            $short += self::countArrangements($springs, $groups);
            $long  += self::countArrangements(
                implode('?', array_fill(0, self::FOLDS, $springs)),
                array_merge(...array_fill(0, self::FOLDS, $groups)),
            );
        }

        self::result($short);
        self::result($long);
    }

    public static function day(): int
    {
        return 12;
    }

    private static function countArrangements(string $springs, array $groups): int
    {
        $springs .= '.';
        $length  = strlen($springs);
        $count   = count($groups);
        $ways    = [[0 => 1]];

        for ($i = 0; $i < $length; $i++) {
            $next = [];

            foreach ($ways as $matched => $runs) {
                foreach ($runs as $run => $number) {
                    foreach (['.', '#'] as $char) {
                        if ($springs[$i] !== '?' && $springs[$i] !== $char) {
                            continue;
                        }

                        if ($char === '#') {
                            if ($matched < $count && $run < $groups[$matched]) {
                                $next[$matched][$run + 1] = ($next[$matched][$run + 1] ?? 0) + $number;
                            }
                        } elseif ($run === 0) {
                            $next[$matched][0] = ($next[$matched][0] ?? 0) + $number;
                        } elseif ($run === $groups[$matched]) {
                            $next[$matched + 1][0] = ($next[$matched + 1][0] ?? 0) + $number;
                        }
                    }
                }
            }

            $ways = $next;
        }

        return $ways[$count][0] ?? 0;
    }
}
