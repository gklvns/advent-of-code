<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class GrovePositioningSystem extends Task
{
    private const int   DECRYPTION_KEY = 811589153;
    private const int   SHORT_ROUNDS   = 1;
    private const int   LONG_ROUNDS    = 10;
    private const array OFFSETS        = [1000, 2000, 3000];

    public static function day(): int
    {
        return 20;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), File::lines($file));
    }

    protected static function partOne(array $numbers): int
    {
        return self::sumCoordinates($numbers, self::SHORT_ROUNDS);
    }

    protected static function partTwo(array $numbers): int
    {
        return self::sumCoordinates(
            array_map(static fn (int $number): int => $number * self::DECRYPTION_KEY, $numbers),
            self::LONG_ROUNDS,
        );
    }

    private static function sumCoordinates(array $numbers, int $rounds): int
    {
        $count = count($numbers);
        $order = array_keys($numbers);

        for ($round = 0; $round < $rounds; $round++) {
            foreach ($numbers as $index => $number) {
                $position = array_search($index, $order, true);

                array_splice($order, $position, 1);
                array_splice($order, Math::mod($position + $number, $count - 1), 0, [$index]);
            }
        }

        $mixed = array_map(static fn (int $index): int => $numbers[$index], $order);
        $zero  = array_search(0, $mixed, true);

        return array_sum(array_map(static fn (int $offset): int => $mixed[($zero + $offset) % $count], self::OFFSETS));
    }
}
