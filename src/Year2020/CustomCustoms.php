<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CustomCustoms extends Task
{
    public static function day(): int
    {
        return 6;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $group): array => array_map(
                static fn (string $person): array => str_split(trim($person)),
                preg_split('/\R/', trim($group)),
            ),
            preg_split('/\R\R/', trim(File::contents($file))),
        );
    }

    protected static function partOne(array $groups): int
    {
        return array_sum(
            array_map(
                static fn (array $group): int => count(array_unique(array_merge(...$group))),
                $groups,
            ),
        );
    }

    protected static function partTwo(array $groups): int
    {
        return array_sum(
            array_map(
                static fn (array $group): int => count(array_intersect(...$group)),
                $groups,
            ),
        );
    }
}
