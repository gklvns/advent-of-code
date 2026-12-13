<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class HauntedWasteland extends Task
{
    public static function day(): int
    {
        return 8;
    }

    protected static function parse(string $file): array
    {
        $lines        = File::lines($file);
        $instructions = trim(array_shift($lines));
        $network      = [];

        foreach ($lines as $line) {
            preg_match('/(\w+) = \((\w+), (\w+)\)/', $line, $matches);

            $network[$matches[1]] = [$matches[2], $matches[3]];
        }

        return [$instructions, $network];
    }

    protected static function partOne(array $map): int
    {
        [$instructions, $network] = $map;

        return isset($network['AAA'])
            ? self::countSteps($instructions, $network, 'AAA', static fn (string $node): bool => $node === 'ZZZ')
            : 0;
    }

    protected static function partTwo(array $map): int
    {
        [$instructions, $network] = $map;

        $starts = array_filter(array_keys($network), static fn (string $node): bool => str_ends_with($node, 'A'));

        return array_reduce(
            array_map(
                static fn (string $node): int => self::countSteps(
                    $instructions,
                    $network,
                    $node,
                    static fn (string $node): bool => str_ends_with($node, 'Z'),
                ),
                $starts,
            ),
            Math::lcm(...),
            1,
        );
    }

    private static function countSteps(string $instructions, array $network, string $node, callable $isEnd): int
    {
        $length = strlen($instructions);

        for ($steps = 0; !$isEnd($node); $steps++) {
            $node = $network[$node][$instructions[$steps % $length] === 'L' ? 0 : 1];
        }

        return $steps;
    }
}
