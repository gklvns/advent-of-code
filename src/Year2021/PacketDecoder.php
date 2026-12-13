<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PacketDecoder extends Task
{
    private const int LITERAL = 4;

    public static function day(): int
    {
        return 16;
    }

    protected static function parse(string $file): string
    {
        $bits = '';

        foreach (str_split(trim(File::contents($file))) as $digit) {
            $bits .= str_pad(base_convert($digit, 16, 2), 4, '0', STR_PAD_LEFT);
        }

        return $bits;
    }

    protected static function partOne(string $bits): int
    {
        $versions = 0;
        $position = 0;

        self::decode($bits, $position, $versions);

        return $versions;
    }

    protected static function partTwo(string $bits): int
    {
        $versions = 0;
        $position = 0;

        return self::decode($bits, $position, $versions);
    }

    private static function decode(string $bits, int &$position, int &$versions): int
    {
        $versions += (int) bindec(substr($bits, $position, 3));
        $type      = (int) bindec(substr($bits, $position + 3, 3));
        $position += 6;

        if ($type === self::LITERAL) {
            $number = '';

            do {
                $group     = substr($bits, $position, 5);
                $number   .= substr($group, 1);
                $position += 5;
            } while ($group[0] === '1');

            return (int) bindec($number);
        }

        $values = [];

        if ($bits[$position++] === '0') {
            $length    = (int) bindec(substr($bits, $position, 15));
            $position += 15;
            $end       = $position + $length;

            while ($position < $end) {
                $values[] = self::decode($bits, $position, $versions);
            }
        } else {
            $count     = (int) bindec(substr($bits, $position, 11));
            $position += 11;

            for ($i = 0; $i < $count; $i++) {
                $values[] = self::decode($bits, $position, $versions);
            }
        }

        return match ($type) {
            0 => array_sum($values),
            1 => array_product($values),
            2 => min($values),
            3 => max($values),
            5 => (int) ($values[0] > $values[1]),
            6 => (int) ($values[0] < $values[1]),
            default => (int) ($values[0] === $values[1]),
        };
    }
}
