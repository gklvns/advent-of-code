<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ArithmeticLogicUnit extends Task
{
    private const int BLOCK_LENGTH = 18;
    private const int DIVIDE_LINE  = 4;
    private const int CHECK_LINE   = 5;
    private const int OFFSET_LINE  = 15;

    public static function run(string $file): void
    {
        $lines = array_map(trim(...), File::lines($file));

        if (count($lines) % self::BLOCK_LENGTH !== 0) {
            return;
        }

        $largest  = array_fill(0, count($lines) / self::BLOCK_LENGTH, 0);
        $smallest = $largest;
        $stack    = [];

        foreach (array_chunk($lines, self::BLOCK_LENGTH) as $index => $block) {
            $divisor = (int) substr($block[self::DIVIDE_LINE], 6);
            $check   = (int) substr($block[self::CHECK_LINE], 6);
            $offset  = (int) substr($block[self::OFFSET_LINE], 6);

            if ($divisor === 1) {
                $stack[] = [$index, $offset];

                continue;
            }

            [$partner, $partnerOffset] = array_pop($stack);

            $difference = $partnerOffset + $check;

            $largest[$partner]  = min(9, 9 - $difference);
            $largest[$index]    = $largest[$partner] + $difference;
            $smallest[$partner] = max(1, 1 - $difference);
            $smallest[$index]   = $smallest[$partner] + $difference;
        }

        self::result(implode('', $largest));
        self::result(implode('', $smallest));
    }

    public static function day(): int
    {
        return 24;
    }
}
