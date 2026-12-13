<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Dive extends Task
{
    public static function run(string $file): void
    {
        $position = 0;
        $depth    = 0;
        $aim      = 0;
        $aimDepth = 0;

        foreach (File::lines($file) as $line) {
            [$command, $units] = explode(' ', trim($line));

            $units = (int) $units;

            switch ($command) {
                case 'forward':
                    $position += $units;
                    $aimDepth += $aim * $units;
                    break;
                case 'down':
                    $depth += $units;
                    $aim   += $units;
                    break;
                case 'up':
                    $depth -= $units;
                    $aim   -= $units;
                    break;
            }
        }

        self::result($position * $depth);
        self::result($position * $aimDepth);
    }

    public static function day(): int
    {
        return 2;
    }
}
