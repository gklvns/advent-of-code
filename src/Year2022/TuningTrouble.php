<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TuningTrouble extends Task
{
    private const int PACKET_LENGTH  = 4;
    private const int MESSAGE_LENGTH = 14;

    public static function day(): int
    {
        return 6;
    }

    protected static function parse(string $file): string
    {
        return trim(File::contents($file));
    }

    protected static function partOne(string $signal): int
    {
        return self::findMarker($signal, self::PACKET_LENGTH);
    }

    protected static function partTwo(string $signal): int
    {
        return self::findMarker($signal, self::MESSAGE_LENGTH);
    }

    private static function findMarker(string $signal, int $length): int
    {
        for ($end = $length, $total = strlen($signal); $end <= $total; $end++) {
            if (count(array_unique(str_split(substr($signal, $end - $length, $length)))) === $length) {
                return $end;
            }
        }

        return 0;
    }
}
