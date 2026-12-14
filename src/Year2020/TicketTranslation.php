<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class TicketTranslation extends Task
{
    private const string PREFIX = 'departure';

    public static function day(): int
    {
        return 16;
    }

    protected static function parse(string $file): array
    {
        [$ruleBlock, $mineBlock, $nearbyBlock] = preg_split('/\R\R/', trim(File::contents($file)));

        $rules = [];

        foreach (preg_split('/\R/', $ruleBlock) as $line) {
            preg_match('/^(.+): (\d+)-(\d+) or (\d+)-(\d+)$/', trim($line), $matches);

            $rules[$matches[1]] = [[(int) $matches[2], (int) $matches[3]], [(int) $matches[4], (int) $matches[5]]];
        }

        $tickets = array_map(
            static fn (string $line): array => array_map(intval(...), explode(',', trim($line))),
            array_slice(preg_split('/\R/', trim($nearbyBlock)), 1),
        );

        return [$rules, array_map(intval(...), explode(',', trim(explode("\n", trim($mineBlock))[1]))), $tickets];
    }

    protected static function partOne(array $notes): int
    {
        [$rules, , $tickets] = $notes;

        $errors = 0;

        foreach ($tickets as $ticket) {
            foreach ($ticket as $value) {
                $errors += self::matchesAny($rules, $value) ? 0 : $value;
            }
        }

        return $errors;
    }

    protected static function partTwo(array $notes): int
    {
        [, $mine] = $notes;

        $product = 1;

        foreach (self::identifyFields($notes) as $name => $column) {
            if (str_starts_with($name, self::PREFIX)) {
                $product *= $mine[$column];
            }
        }

        return $product;
    }

    private static function identifyFields(array $notes): array
    {
        [$rules, , $tickets] = $notes;

        $valid = array_values(
            array_filter(
                $tickets,
                static fn (array $ticket): bool => array_all(
                    $ticket,
                    static fn (int $value): bool => self::matchesAny($rules, $value),
                ),
            ),
        );

        $candidates = [];

        foreach ($rules as $name => $ranges) {
            $candidates[$name] = array_values(
                array_filter(
                    array_keys($valid[0]),
                    static fn (int $column): bool => array_all(
                        $valid,
                        static fn (array $ticket): bool => self::inRanges($ranges, $ticket[$column]),
                    ),
                ),
            );
        }

        $fields = [];

        while ($candidates !== []) {
            $name = array_search(1, array_map(count(...), $candidates), true);

            if ($name === false) {
                break;
            }

            $column = $candidates[$name][0];
            $fields[$name] = $column;

            unset($candidates[$name]);

            foreach ($candidates as $other => $columns) {
                $candidates[$other] = array_values(array_diff($columns, [$column]));
            }
        }

        return $fields;
    }

    private static function matchesAny(array $rules, int $value): bool
    {
        return array_any($rules, static fn (array $ranges): bool => self::inRanges($ranges, $value));
    }

    private static function inRanges(array $ranges, int $value): bool
    {
        return array_any($ranges, static fn (array $range): bool => $value >= $range[0] && $value <= $range[1]);
    }
}
