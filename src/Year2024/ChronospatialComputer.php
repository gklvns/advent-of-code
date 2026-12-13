<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ChronospatialComputer extends Task
{
    private const int BITS = 3;

    public static function day(): int
    {
        return 17;
    }

    protected static function parse(string $file): array
    {
        preg_match_all('/\d+/', File::contents($file), $matches);

        return [
            (int) $matches[0][0],
            (int) $matches[0][1],
            (int) $matches[0][2],
            array_map(intval(...), array_slice($matches[0], 3)),
        ];
    }

    protected static function partOne(array $machine): string
    {
        [$a, $b, $c, $program] = $machine;

        return implode(',', self::execute($program, $a, $b, $c));
    }

    protected static function partTwo(array $machine): ?int
    {
        return self::search($machine[3], 0, 1);
    }

    private static function search(array $program, int $a, int $length): ?int
    {
        if ($length > count($program)) {
            return $a;
        }

        $expected = array_slice($program, -$length);

        for ($digit = 0; $digit < 1 << self::BITS; $digit++) {
            $candidate = ($a << self::BITS) + $digit;

            if (self::execute($program, $candidate, 0, 0) === $expected) {
                $found = self::search($program, $candidate, $length + 1);

                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    private static function execute(array $program, int $a, int $b, int $c): array
    {
        $output = [];
        $count  = count($program);

        for ($pointer = 0; $pointer < $count; $pointer += 2) {
            $operand = $program[$pointer + 1];
            $combo   = match ($operand) {
                4 => $a,
                5 => $b,
                6 => $c,
                default => $operand,
            };

            switch ($program[$pointer]) {
                case 0:
                    $a >>= $combo;
                    break;
                case 1:
                    $b ^= $operand;
                    break;
                case 2:
                    $b = $combo % 8;
                    break;
                case 3:
                    if ($a !== 0) {
                        $pointer = $operand - 2;
                    }
                    break;
                case 4:
                    $b ^= $c;
                    break;
                case 5:
                    $output[] = $combo % 8;
                    break;
                case 6:
                    $b = $a >> $combo;
                    break;
                case 7:
                    $c = $a >> $combo;
                    break;
            }
        }

        return $output;
    }
}
