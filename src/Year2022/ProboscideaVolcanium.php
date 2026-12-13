<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ProboscideaVolcanium extends Task
{
    private const int ALONE_MINUTES    = 30;
    private const int TOGETHER_MINUTES = 26;

    private static array $flows     = [];
    private static array $distances = [];
    private static array $best      = [];

    public static function run(string $file): void
    {
        $rates   = [];
        $tunnels = [];

        foreach (File::lines($file) as $line) {
            preg_match('/Valve (\w+) has flow rate=(\d+); tunnels? leads? to valves? (.+)/', trim($line), $matches);

            $rates[$matches[1]]   = (int) $matches[2];
            $tunnels[$matches[1]] = explode(', ', $matches[3]);
        }

        $useful = array_keys(array_filter($rates));

        self::$flows = [];

        foreach ($useful as $index => $valve) {
            self::$flows[$index] = $rates[$valve];
        }

        $sources = ['AA' => 'AA'] + $useful;

        self::$distances = [];

        foreach ($sources as $key => $from) {
            $distances = [$from => 0];
            $queue     = [$from];

            for ($i = 0; $i < count($queue); $i++) {
                foreach ($tunnels[$queue[$i]] as $next) {
                    if (!isset($distances[$next])) {
                        $distances[$next] = $distances[$queue[$i]] + 1;
                        $queue[]          = $next;
                    }
                }
            }

            foreach ($useful as $index => $to) {
                self::$distances[$key][$index] = $distances[$to];
            }
        }

        self::$best = [];
        self::explore('AA', self::ALONE_MINUTES, 0, 0);

        self::result(max(self::$best));

        self::$best = [];
        self::explore('AA', self::TOGETHER_MINUTES, 0, 0);

        $useful = self::$best;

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

        self::result($best);
    }

    public static function day(): int
    {
        return 16;
    }

    private static function explore(string|int $valve, int $minutes, int $opened, int $pressure): void
    {
        self::$best[$opened] = max(self::$best[$opened] ?? 0, $pressure);

        foreach (self::$flows as $index => $flow) {
            if (($opened & (1 << $index)) !== 0) {
                continue;
            }

            $remaining = $minutes - self::$distances[$valve][$index] - 1;

            if ($remaining > 0) {
                self::explore($index, $remaining, $opened | (1 << $index), $pressure + $remaining * $flow);
            }
        }
    }
}
