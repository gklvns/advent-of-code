<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Snowverload extends Task
{
    private const int CUT_SIZE = 3;

    public static function day(): int
    {
        return 25;
    }

    protected static function parse(string $file): array
    {
        $graph = [];

        foreach (File::lines($file) as $line) {
            [$name, $neighbours] = explode(': ', trim($line));

            foreach (explode(' ', $neighbours) as $neighbour) {
                $graph[$name][$neighbour] = 1;
                $graph[$neighbour][$name] = 1;
            }
        }

        return $graph;
    }

    protected static function partOne(array $graph): ?int
    {
        $nodes  = array_keys($graph);
        $source = $nodes[0];

        foreach (array_slice($nodes, 1) as $target) {
            $capacity = $graph;
            $flow     = 0;

            while ($flow <= self::CUT_SIZE && self::augment($capacity, $source, $target)) {
                $flow++;
            }

            if ($flow === self::CUT_SIZE) {
                $size = count(self::reachable($capacity, $source));

                return $size * (count($nodes) - $size);
            }
        }

        return null;
    }

    private static function augment(array &$capacity, string $source, string $target): bool
    {
        $parents = [$source => $source];
        $queue   = [$source];

        for ($i = 0; $i < count($queue) && !isset($parents[$target]); $i++) {
            foreach ($capacity[$queue[$i]] as $next => $remaining) {
                if ($remaining > 0 && !isset($parents[$next])) {
                    $parents[$next] = $queue[$i];
                    $queue[]        = $next;
                }
            }
        }

        if (!isset($parents[$target])) {
            return false;
        }

        for ($node = $target; $node !== $source; $node = $parents[$node]) {
            $capacity[$parents[$node]][$node]--;
            $capacity[$node][$parents[$node]]++;
        }

        return true;
    }

    private static function reachable(array $capacity, string $source): array
    {
        $seen  = [$source => true];
        $queue = [$source];

        for ($i = 0; $i < count($queue); $i++) {
            foreach ($capacity[$queue[$i]] as $next => $remaining) {
                if ($remaining > 0 && !isset($seen[$next])) {
                    $seen[$next] = true;
                    $queue[]     = $next;
                }
            }
        }

        return $seen;
    }
}
