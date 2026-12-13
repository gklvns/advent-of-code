<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CampCleanup extends Task
{
    public static function run(string $file): void
    {
        $contained  = 0;
        $overlapped = 0;

        foreach (File::lines($file) as $line) {
            [$a, $b, $c, $d] = array_map(intval(...), preg_split('/[-,]/', trim($line)));

            $contained  += $a <= $c && $b >= $d || $c <= $a && $d >= $b ? 1 : 0;
            $overlapped += $a <= $d && $c <= $b ? 1 : 0;
        }

        self::result($contained);
        self::result($overlapped);
    }

    public static function day(): int
    {
        return 4;
    }
}
