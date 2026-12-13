<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CrossedWires extends Task
{
    private const int SWAPPED_WIRES = 8;

    private static array $values = [];
    private static array $gates  = [];

    public static function run(string $file): void
    {
        self::$values = [];
        self::$gates  = [];

        foreach (File::lines($file) as $line) {
            if (str_contains($line, ':')) {
                [$wire, $value] = explode(': ', trim($line));

                self::$values[$wire] = (int) $value;
            } else {
                [$a, $operation, $b, , $output] = explode(' ', trim($line));

                self::$gates[$output] = [$a, $operation, $b];
            }
        }

        self::readOutput();
        self::findSwappedWires();
    }

    public static function day(): int
    {
        return 24;
    }

    private static function readOutput(): void
    {
        $outputs = array_filter(array_keys(self::$gates), static fn (string $wire): bool => $wire[0] === 'z');

        rsort($outputs);

        $number = 0;

        foreach ($outputs as $wire) {
            $number = ($number << 1) | self::evaluate($wire);
        }

        self::result($number);
    }

    private static function evaluate(string $wire): int
    {
        if (isset(self::$values[$wire])) {
            return self::$values[$wire];
        }

        [$a, $operation, $b] = self::$gates[$wire];

        $a = self::evaluate($a);
        $b = self::evaluate($b);

        return self::$values[$wire] = match ($operation) {
            'AND' => $a & $b,
            'OR' => $a | $b,
            default => $a ^ $b,
        };
    }

    private static function findSwappedWires(): void
    {
        $last      = max(array_filter(array_keys(self::$gates), static fn (string $wire): bool => $wire[0] === 'z'));
        $consumers = [];

        foreach (self::$gates as [$a, $operation, $b]) {
            $consumers[$a][] = $operation;
            $consumers[$b][] = $operation;
        }

        $wrong = [];

        foreach (self::$gates as $output => [$a, $operation, $b]) {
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

        if (count($wrong) === self::SWAPPED_WIRES) {
            sort($wrong);

            self::result(implode(',', $wrong));
        }
    }
}
