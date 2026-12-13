<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MonkeyInTheMiddle extends Task
{
    private const int SHORT_ROUNDS = 20;
    private const int LONG_ROUNDS  = 10000;
    private const int RELIEF       = 3;
    private const int BUSIEST      = 2;

    public static function day(): int
    {
        return 11;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $block): array {
                preg_match('/Starting items: ([\d, ]+)/', $block, $items);
                preg_match('/new = old ([*+]) (\w+)/', $block, $operation);
                preg_match(
                    '/divisible by (\d+)\s+If true: throw to monkey (\d+)\s+If false: throw to monkey (\d+)/',
                    $block,
                    $test,
                );

                return [
                    array_map(intval(...), explode(', ', trim($items[1]))),
                    $operation[1],
                    $operation[2],
                    (int) $test[1],
                    (int) $test[2],
                    (int) $test[3],
                ];
            },
            preg_split('/\R\R/', trim(File::contents($file))),
        );
    }

    protected static function partOne(array $monkeys): int
    {
        return self::monkeyBusiness($monkeys, self::SHORT_ROUNDS, true);
    }

    protected static function partTwo(array $monkeys): int
    {
        return self::monkeyBusiness($monkeys, self::LONG_ROUNDS, false);
    }

    private static function monkeyBusiness(array $monkeys, int $rounds, bool $relief): int
    {
        $modulus   = array_product(array_column($monkeys, 3));
        $inspected = array_fill(0, count($monkeys), 0);

        for ($round = 0; $round < $rounds; $round++) {
            foreach (array_keys($monkeys) as $index) {
                [$items, $operator, $operand, $divisor, $ifTrue, $ifFalse] = $monkeys[$index];

                foreach ($items as $item) {
                    $value = $operand === 'old' ? $item : (int) $operand;
                    $item  = $operator === '*' ? $item * $value : $item + $value;
                    $item  = $relief ? intdiv($item, self::RELIEF) : $item % $modulus;

                    $monkeys[$item % $divisor === 0 ? $ifTrue : $ifFalse][0][] = $item;
                }

                $inspected[$index]  += count($items);
                $monkeys[$index][0] = [];
            }
        }

        rsort($inspected);

        return array_product(array_slice($inspected, 0, self::BUSIEST));
    }
}
