<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ProboscideaVolcanium extends Task
{
    private const int ALONE_MINUTES    = 30;
    private const int TOGETHER_MINUTES = 26;

    public static function day(): int
    {
        return 16;
    }

    protected static function parse(string $file): array
    {
        $rates   = [];
        $tunnels = [];

        foreach (File::lines($file) as $line) {
            preg_match('/Valve (\w+) has flow rate=(\d+); tunnels? leads? to valves? (.+)/', trim($line), $matches);

            $rates[$matches[1]]   = (int) $matches[2];
            $tunnels[$matches[1]] = explode(', ', $matches[3]);
        }

        $useful = array_keys(array_filter($rates));
        $flows  = [];

        foreach ($useful as $index => $valve) {
            $flows[$index] = $rates[$valve];
        }

        $sources   = ['AA' => 'AA'] + $useful;
        $distances = [];

        foreach ($sources as $key => $from) {
            $reached = [$from => 0];
            $queue   = [$from];

            for ($i = 0; $i < count($queue); $i++) {
                foreach ($tunnels[$queue[$i]] as $next) {
                    if (!isset($reached[$next])) {
                        $reached[$next] = $reached[$queue[$i]] + 1;
                        $queue[]        = $next;
                    }
                }
            }

            foreach ($useful as $index => $to) {
                $distances[$key][$index] = $reached[$to];
            }
        }

        return [$flows, $distances];
    }

    protected static function partOne(array $volcano): int
    {
        [$flows, $distances] = $volcano;

        $best = [];

        self::explore($flows, $distances, $best, 'AA', self::ALONE_MINUTES, 0, 0);

        return max($best);
    }

    protected static function partTwo(array $volcano): int
    {
        [$flows, $distances] = $volcano;

        $useful = [];

        self::explore($flows, $distances, $useful, 'AA', self::TOGETHER_MINUTES, 0, 0);

        arsort($useful);

        $masks = array_keys($useful);
        $best  = 0;

        foreach ($masks as $i => $first) {
            if ($useful[$first] * 2 <= $best) {
                break;
            }

            foreach (array_slice($masks, $i) as $second) {
                if ($useful[$first] + $useful[$second] <= $best) {
                    break;
                }

                if (($first & $second) === 0) {
                    $best = $useful[$first] + $useful[$second];
                }
            }
        }

        return $best;
    }

    private static function explore(array $flows, array $distances, array &$best, string|int $valve, int $minutes, int $opened, int $pressure): void
    {
        $best[$opened] = max($best[$opened] ?? 0, $pressure);

        foreach ($flows as $index => $flow) {
            if (($opened & (1 << $index)) !== 0) {
                continue;
            }

            $remaining = $minutes - $distances[$valve][$index] - 1;

            if ($remaining > 0) {
                self::explore($flows, $distances, $best, $index, $remaining, $opened | (1 << $index), $pressure + $remaining * $flow);
            }
        }
    }
}
