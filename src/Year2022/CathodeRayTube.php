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

    public static function run(string $file): void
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

        foreach (File::lines($file) as $line) {
            $tick();

            if (str_starts_with($line, 'addx')) {
                $tick();

                $register += (int) substr($line, 5);
            }
        }

        self::result($strength);
        self::result("\n" . rtrim(implode("\n", array_map(rtrim(...), str_split($pixels, self::WIDTH)))));
    }

    public static function day(): int
    {
        return 10;
    }
}
