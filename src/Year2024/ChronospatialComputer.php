<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ChronospatialComputer extends Task
{
    private const int BITS = 3;

    private static array $program = [];

    public static function run(string $file): void
    {
        preg_match_all('/\d+/', File::contents($file), $matches);

        [$a, $b, $c, $program] = [
            (int) $matches[0][0],
            (int) $matches[0][1],
            (int) $matches[0][2],
            array_map(intval(...), array_slice($matches[0], 3)),
        ];

        self::$program = $program;

        self::result(implode(',', self::execute($a, $b, $c)));

        $found = self::search(0, 1);

        if ($found !== null) {
            self::result($found);
        }
    }

    public static function day(): int
    {
        return 17;
    }

    private static function search(int $a, int $length): ?int
    {
        if ($length > count(self::$program)) {
            return $a;
        }

        $expected = array_slice(self::$program, -$length);

        for ($digit = 0; $digit < 1 << self::BITS; $digit++) {
            $candidate = ($a << self::BITS) + $digit;

            if (self::execute($candidate, 0, 0) === $expected) {
                $found = self::search($candidate, $length + 1);

                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    private static function execute(int $a, int $b, int $c): array
    {
        $output = [];
        $count  = count(self::$program);

        for ($pointer = 0; $pointer < $count; $pointer += 2) {
            $operand = self::$program[$pointer + 1];
            $combo   = match ($operand) {
                4 => $a,
                5 => $b,
                6 => $c,
                default => $operand,
            };

            switch (self::$program[$pointer]) {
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
