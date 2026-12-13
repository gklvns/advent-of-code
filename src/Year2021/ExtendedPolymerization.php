<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ExtendedPolymerization extends Task
{
    private const int SHORT_STEPS = 10;
    private const int LONG_STEPS  = 40;

    public static function day(): int
    {
        return 14;
    }

    protected static function parse(string $file): array
    {
        [$template, $rules] = preg_split('/\R\R/', trim(File::contents($file)));

        $inserts = [];

        foreach (preg_split('/\R/', $rules) as $line) {
            [$pair, $element] = explode(' -> ', trim($line));

            $inserts[$pair] = $element;
        }

        return [trim($template), $inserts];
    }

    protected static function partOne(array $polymer): int
    {
        return self::spread($polymer, self::SHORT_STEPS);
    }

    protected static function partTwo(array $polymer): int
    {
        return self::spread($polymer, self::LONG_STEPS);
    }

    private static function spread(array $polymer, int $steps): int
    {
        [$template, $inserts] = $polymer;

        $pairs = [];

        for ($i = 0, $length = strlen($template) - 1; $i < $length; $i++) {
            $pair         = substr($template, $i, 2);
            $pairs[$pair] = ($pairs[$pair] ?? 0) + 1;
        }

        for ($step = 0; $step < $steps; $step++) {
            $next = [];

            foreach ($pairs as $pair => $count) {
                $element = $inserts[$pair];

                $next[$pair[0] . $element] = ($next[$pair[0] . $element] ?? 0) + $count;
                $next[$element . $pair[1]] = ($next[$element . $pair[1]] ?? 0) + $count;
            }

            $pairs = $next;
        }

        $elements = [$template[-1] => 1];

        foreach ($pairs as $pair => $count) {
            $elements[$pair[0]] = ($elements[$pair[0]] ?? 0) + $count;
        }

        return max($elements) - min($elements);
    }
}
