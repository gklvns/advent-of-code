<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CathodeRayTube extends Task
{
    private const int FIRST_SAMPLE = 20;
    private const int SAMPLE_STEP  = 40;
    private const int LAST_SAMPLE  = 220;
    private const int WIDTH        = 40;

    public static function day(): int
    {
        return 10;
    }

    protected static function parse(string $file): array
    {
        return File::lines($file);
    }

    protected static function partOne(array $program): int
    {
        return self::simulate($program)[0];
    }

    protected static function partTwo(array $program): string
    {
        return "\n" . rtrim(implode("\n", array_map(rtrim(...), str_split(self::simulate($program)[1], self::WIDTH))));
    }

    private static function simulate(array $program): array
    {
        $register = 1;
        $cycle    = 0;
        $strength = 0;
        $pixels   = '';

        $tick = static function () use (&$register, &$cycle, &$strength, &$pixels): void {
            $column = $cycle % self::WIDTH;

            $pixels .= abs($column - $register) <= 1 ? '#' : ' ';

            $cycle++;

            if ($cycle >= self::FIRST_SAMPLE && $cycle <= self::LAST_SAMPLE && ($cycle - self::FIRST_SAMPLE) % self::SAMPLE_STEP === 0) {
                $strength += $cycle * $register;
            }
        };

        foreach ($program as $line) {
            $tick();

            if (str_starts_with($line, 'addx')) {
                $tick();

                $register += (int) substr($line, 5);
            }
        }

        return [$strength, $pixels];
    }
}
