<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HandheldHalting extends Task
{
    private const array SWAPPED = ['jmp' => 'nop', 'nop' => 'jmp'];

    public static function day(): int
    {
        return 8;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                [$operation, $argument] = explode(' ', trim($line));

                return [$operation, (int) $argument];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $program): int
    {
        return self::execute($program)[1];
    }

    protected static function partTwo(array $program): ?int
    {
        foreach ($program as $index => [$operation, $argument]) {
            if (!isset(self::SWAPPED[$operation])) {
                continue;
            }

            $program[$index] = [self::SWAPPED[$operation], $argument];

            [$terminated, $accumulator] = self::execute($program);

            if ($terminated) {
                return $accumulator;
            }

            $program[$index] = [$operation, $argument];
        }

        return null;
    }

    private static function execute(array $program): array
    {
        $accumulator = 0;
        $pointer     = 0;
        $visited     = [];
        $count       = count($program);

        while ($pointer < $count && !isset($visited[$pointer])) {
            $visited[$pointer] = true;

            [$operation, $argument] = $program[$pointer];

            match ($operation) {
                'acc' => $accumulator += $argument,
                default => null,
            };

            $pointer += $operation === 'jmp' ? $argument : 1;
        }

        return [$pointer >= $count, $accumulator];
    }
}
