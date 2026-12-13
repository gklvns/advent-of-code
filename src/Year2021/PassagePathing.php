<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PassagePathing extends Task
{
    public static function day(): int
    {
        return 12;
    }

    protected static function parse(string $file): array
    {
        $caves = [];

        foreach (File::lines($file) as $line) {
            [$a, $b] = explode('-', trim($line));

            $caves[$a][] = $b;
            $caves[$b][] = $a;
        }

        return $caves;
    }

    protected static function partOne(array $caves): int
    {
        return self::countPaths($caves, 'start', ['start' => true], false);
    }

    protected static function partTwo(array $caves): int
    {
        return self::countPaths($caves, 'start', ['start' => true], true);
    }

    private static function countPaths(array $caves, string $cave, array $visited, bool $mayRevisit): int
    {
        if ($cave === 'end') {
            return 1;
        }

        $paths = 0;

        foreach ($caves[$cave] as $next) {
            if ($next === 'start') {
                continue;
            }

            $isSmall = ctype_lower($next);

            if (!$isSmall) {
                $paths += self::countPaths($caves, $next, $visited, $mayRevisit);
            } elseif (!isset($visited[$next])) {
                $paths += self::countPaths($caves, $next, $visited + [$next => true], $mayRevisit);
            } elseif ($mayRevisit) {
                $paths += self::countPaths($caves, $next, $visited, false);
            }
        }

        return $paths;
    }
}
