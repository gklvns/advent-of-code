<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BinaryBoarding extends Task
{
    public static function day(): int
    {
        return 5;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $pass): int => (int) bindec(strtr(trim($pass), 'FBLR', '0101')),
            File::lines($file),
        );
    }

    protected static function partOne(array $seats): int
    {
        return max($seats);
    }

    protected static function partTwo(array $seats): ?int
    {
        $free = array_diff(range(min($seats), max($seats)), $seats);

        return $free === [] ? null : reset($free);
    }
}
