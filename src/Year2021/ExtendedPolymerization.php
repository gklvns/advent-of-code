<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ExtendedPolymerization extends Task
{
    private const int SHORT_STEPS = 10;
    private const int LONG_STEPS  = 40;

    public static function run(string $file): void
    {
        [$template, $rules] = preg_split('/\R\R/', trim(File::contents($file)));

        $template = trim($template);
        $inserts  = [];

        foreach (preg_split('/\R/', $rules) as $line) {
            [$pair, $element] = explode(' -> ', trim($line));

            $inserts[$pair] = $element;
        }

        self::result(self::spread($template, $inserts, self::SHORT_STEPS));
        self::result(self::spread($template, $inserts, self::LONG_STEPS));
    }

    public static function day(): int
    {
        return 14;
    }

    private static function spread(string $template, array $inserts, int $steps): int
    {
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
