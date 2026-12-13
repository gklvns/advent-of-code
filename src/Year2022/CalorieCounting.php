<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CalorieCounting extends Task
{
    private const int TOP = 3;

    public static function run(string $file): void
    {
        $totals = array_map(
            static fn (string $elf): int => array_sum(array_map(intval(...), preg_split('/\R/', trim($elf)))),
            preg_split('/\R\R/', trim(File::contents($file))),
        );

        rsort($totals);

        self::result($totals[0]);
        self::result(array_sum(array_slice($totals, 0, self::TOP)));
    }

    public static function day(): int
    {
        return 1;
    }
}
