<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TuningTrouble extends Task
{
    private const int PACKET_LENGTH  = 4;
    private const int MESSAGE_LENGTH = 14;

    public static function run(string $file): void
    {
        $signal = trim(File::contents($file));

        self::result(self::findMarker($signal, self::PACKET_LENGTH));
        self::result(self::findMarker($signal, self::MESSAGE_LENGTH));
    }

    public static function day(): int
    {
        return 6;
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
