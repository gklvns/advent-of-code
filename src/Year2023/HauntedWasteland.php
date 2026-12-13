<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class HauntedWasteland extends Task
{
    private static string $instructions = '';
    private static array  $network      = [];

    public static function run(string $file): void
    {
        $lines = File::lines($file);

        self::$instructions = trim(array_shift($lines));
        self::$network      = [];

        foreach ($lines as $line) {
            preg_match('/(\w+) = \((\w+), (\w+)\)/', $line, $matches);

            self::$network[$matches[1]] = [$matches[2], $matches[3]];
        }

        self::result(
            isset(self::$network['AAA']) ? self::countSteps(
                'AAA',
                static fn (string $node): bool => $node === 'ZZZ',
            ) : 0,
        );

        $starts = array_filter(array_keys(self::$network), static fn (string $node): bool => str_ends_with($node, 'A'));

        self::result(
            array_reduce(
                array_map(
                    static fn (string $node): int => self::countSteps(
                        $node,
                        static fn (string $node): bool => str_ends_with($node, 'Z'),
                    ),
                    $starts,
                ),
                Math::lcm(...),
                1,
            ),
        );
    }

    public static function day(): int
    {
        return 8;
    }

    private static function countSteps(string $node, callable $isEnd): int
    {
        $length = strlen(self::$instructions);

        for ($steps = 0; !$isEnd($node); $steps++) {
            $node = self::$network[$node][self::$instructions[$steps % $length] === 'L' ? 0 : 1];
        }

        return $steps;
    }
}
