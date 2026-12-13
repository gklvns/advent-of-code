<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CampCleanup extends Task
{
    public static function day(): int
    {
        return 4;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => array_map(intval(...), preg_split('/[-,]/', trim($line))),
            File::lines($file),
        );
    }

    protected static function partOne(array $pairs): int
    {
        return count(array_filter($pairs, static fn (array $p): bool => $p[0] <= $p[2] && $p[1] >= $p[3] || $p[2] <= $p[0] && $p[3] >= $p[1]));
    }

    protected static function partTwo(array $pairs): int
    {
        return count(array_filter($pairs, static fn (array $p): bool => $p[0] <= $p[3] && $p[2] <= $p[1]));
    }
}
