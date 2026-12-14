<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class DockingData extends Task
{
    public static function day(): int
    {
        return 14;
    }

    protected static function parse(string $file): array
    {
        $groups = [];

        foreach (File::lines($file) as $line) {
            if (str_starts_with($line, 'mask')) {
                $mask = trim(substr($line, 7));

                $groups[] = [
                    'ones'     => bindec(strtr($mask, 'X', '0')),
                    'zeros'    => bindec(strtr($mask, ['0' => '1', '1' => '0', 'X' => '0'])),
                    'floating' => bindec(strtr($mask, ['X' => '1', '0' => '0', '1' => '0'])),
                    'writes'   => [],
                ];
            } else {
                preg_match('/^mem\[(\d+)] = (\d+)$/', trim($line), $matches);

                $groups[array_key_last($groups)]['writes'][] = [(int) $matches[1], (int) $matches[2]];
            }
        }

        return $groups;
    }

    protected static function partOne(array $groups): int
    {
        $memory = [];

        foreach ($groups as ['ones' => $ones, 'zeros' => $zeros, 'writes' => $writes]) {
            foreach ($writes as [$address, $value]) {
                $memory[$address] = ($value | $ones) & ~$zeros;
            }
        }

        return array_sum($memory);
    }

    protected static function partTwo(array $groups): int
    {
        $memory = [];

        foreach ($groups as ['ones' => $ones, 'floating' => $floating, 'writes' => $writes]) {
            foreach ($writes as [$address, $value]) {
                $base = ($address | $ones) & ~$floating;
                $bits = $floating;

                while (true) {
                    $memory[$base | $bits] = $value;

                    if ($bits === 0) {
                        break;
                    }

                    $bits = ($bits - 1) & $floating;
                }
            }
        }

        return array_sum($memory);
    }
}
