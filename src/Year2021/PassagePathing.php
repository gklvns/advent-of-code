<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PassagePathing extends Task
{
    private static array $caves = [];

    public static function run(string $file): void
    {
        self::$caves = [];

        foreach (File::lines($file) as $line) {
            [$a, $b] = explode('-', trim($line));

            self::$caves[$a][] = $b;
            self::$caves[$b][] = $a;
        }

        self::result(self::countPaths('start', ['start' => true], false));
        self::result(self::countPaths('start', ['start' => true], true));
    }

    public static function day(): int
    {
        return 12;
    }

    private static function countPaths(string $cave, array $visited, bool $mayRevisit): int
    {
        if ($cave === 'end') {
            return 1;
        }

        $paths = 0;

        foreach (self::$caves[$cave] as $next) {
            if ($next === 'start') {
                continue;
            }

            $isSmall = ctype_lower($next);

            if (!$isSmall) {
                $paths += self::countPaths($next, $visited, $mayRevisit);
            } elseif (!isset($visited[$next])) {
                $paths += self::countPaths($next, $visited + [$next => true], $mayRevisit);
            } elseif ($mayRevisit) {
                $paths += self::countPaths($next, $visited, false);
            }
        }

        return $paths;
    }
}
