<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CrossedWires extends Task
{
    private const int SWAPPED_WIRES = 8;

    public static function day(): int
    {
        return 24;
    }

    protected static function parse(string $file): array
    {
        $values = [];
        $gates  = [];

        foreach (File::lines($file) as $line) {
            if (str_contains($line, ':')) {
                [$wire, $value] = explode(': ', trim($line));

                $values[$wire] = (int) $value;
            } else {
                [$a, $operation, $b, , $output] = explode(' ', trim($line));

                $gates[$output] = [$a, $operation, $b];
            }
        }

        return [$values, $gates];
    }

    protected static function partOne(array $circuit): int
    {
        [$values, $gates] = $circuit;

        $outputs = array_filter(array_keys($gates), static fn (string $wire): bool => $wire[0] === 'z');

        rsort($outputs);

        $number = 0;

        foreach ($outputs as $wire) {
            $number = ($number << 1) | self::evaluate($wire, $values, $gates);
        }

        return $number;
    }

    protected static function partTwo(array $circuit): ?string
    {
        [, $gates] = $circuit;

        $last      = max(array_filter(array_keys($gates), static fn (string $wire): bool => $wire[0] === 'z'));
        $consumers = [];

        foreach ($gates as [$a, $operation, $b]) {
            $consumers[$a][] = $operation;
            $consumers[$b][] = $operation;
        }

        $wrong = [];

        foreach ($gates as $output => [$a, $operation, $b]) {
            $fromInputs = in_array($a[0], ['x', 'y'], true);
            $first      = $fromInputs && substr($a, 1) === '00';

            $isWrong = match (true) {
                $output[0] === 'z' && $output !== $last => $operation !== 'XOR',
                $output === $last => $operation !== 'OR',
                $operation === 'XOR' && !$fromInputs => true,
                $operation === 'XOR' => !$first && !in_array('XOR', $consumers[$output] ?? [], true),
                $operation === 'AND' => !$first && !in_array('OR', $consumers[$output] ?? [], true),
                default => false,
            };

            if ($isWrong) {
                $wrong[] = $output;
            }
        }

        if (count($wrong) !== self::SWAPPED_WIRES) {
            return null;
        }

        sort($wrong);

        return implode(',', $wrong);
    }

    private static function evaluate(string $wire, array &$values, array $gates): int
    {
        if (isset($values[$wire])) {
            return $values[$wire];
        }

        [$a, $operation, $b] = $gates[$wire];

        $a = self::evaluate($a, $values, $gates);
        $b = self::evaluate($b, $values, $gates);

        return $values[$wire] = match ($operation) {
            'AND' => $a & $b,
            'OR' => $a | $b,
            default => $a ^ $b,
        };
    }
}
