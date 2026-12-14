<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ComboBreaker extends Task
{
    private const int SUBJECT = 7;
    private const int MODULUS = 20201227;

    public static function day(): int
    {
        return 25;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), File::lines($file));
    }

    protected static function partOne(array $keys): int
    {
        [$card, $door] = $keys;

        $value = 1;
        $loop  = 0;

        while ($value !== $card) {
            $value = $value * self::SUBJECT % self::MODULUS;
            $loop++;
        }

        $key = 1;

        for ($i = 0; $i < $loop; $i++) {
            $key = $key * $door % self::MODULUS;
        }

        return $key;
    }
}
