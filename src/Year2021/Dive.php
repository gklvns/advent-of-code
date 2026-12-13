<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Dive extends Task
{
    public static function day(): int
    {
        return 2;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                [$command, $units] = explode(' ', trim($line));

                return [$command, (int) $units];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $commands): int
    {
        $position = 0;
        $depth    = 0;

        foreach ($commands as [$command, $units]) {
            match ($command) {
                'forward' => $position += $units,
                'down' => $depth += $units,
                'up' => $depth -= $units,
            };
        }

        return $position * $depth;
    }

    protected static function partTwo(array $commands): int
    {
        $position = 0;
        $depth    = 0;
        $aim      = 0;

        foreach ($commands as [$command, $units]) {
            switch ($command) {
                case 'forward':
                    $position += $units;
                    $depth    += $aim * $units;
                    break;
                case 'down':
                    $aim += $units;
                    break;
                case 'up':
                    $aim -= $units;
                    break;
            }
        }

        return $position * $depth;
    }
}
