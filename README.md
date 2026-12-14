# Advent of Code

My [Advent of Code](https://adventofcode.com) solutions, run through a
single [Symfony Console](https://symfony.com/doc/current/components/console.html) command.

## Requirements

- PHP 8.5+
- [Composer](https://getcomposer.org)

```shell
composer install
```

## Usage

```shell
php bin/console <year> [<day> [<part>]] [--example]
```

| Argument / option | Description                                                               |
|-------------------|---------------------------------------------------------------------------|
| `year`            | Year to run, e.g. `2025`.                                                 |
| `day`             | Optional. Day to run (1-25). All available days of the year when omitted. |
| `part`            | Optional. `1` or `2`. Both parts when omitted. Requires `day`.            |
| `-e`, `--example` | Use `example.txt` instead of `input.txt`.                                 |
| `-v`              | Also print how long each day took.                                        |

Examples:

```shell
php bin/console 2025            # every available day of 2025, on input.txt
php bin/console 2025 5          # day 5, both parts
php bin/console 2025 5 2        # day 5, part 2 only
php bin/console 2025 -e         # every day of 2025, on example.txt
php bin/console 2026 3 1 -e -v  # day 3, part 1, on the example, with timing
php bin/console --help
```

Output is one line per part, in the form `Day 05 (Part 2): 348115621205535`. Warnings and timing go to stderr, so the
results can be piped safely. The exit code is non-zero when a day fails or a data file is missing.

Choosing a part runs only that part: the parse step and the requested part, nothing else.

## Data

Puzzle data is read from `data/<year>/<day>/`:

```
data/2025/5/input.txt
data/2025/5/example.txt
```

Each day can have its own data, nothing needs to be configured. If a part needs a different file (typically an example
that only fits one part), add `input<part>.txt` or `example<part>.txt`, for instance `data/2025/11/example2.txt`. That
file is then used for that part, and `input.txt` / `example.txt` for the other.

## Adding a solution

Solutions are discovered automatically, there is no registry to update. Create `src/Year<year>/<ClassName>.php`:

```php
<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class DustyShed extends Task
{
    public static function day(): int
    {
        return 1;
    }

    protected static function parse(string $file): array
    {
        return File::lines($file);
    }

    protected static function partOne(array $lines): int
    {
        return count($lines);
    }

    protected static function partTwo(array $lines): int
    {
        return count($lines) * 2;
    }
}
```

`parse()` reads the file once and returns the input. Each part receives that input and nothing else, so a part never
depends on another part having run. When part 2 needs something part 1 also computes, put it in a private static helper
that both call, and pass the data in as arguments instead of keeping it in static properties.

- A day with only one part (day 25) leaves out `partTwo()`.
- A part returns `null` when it cannot be computed (for example when the example data does not fit it). Nothing is
  printed for that part.
- A solution that does not fit this shape can override `run(string $file)` and call `self::result($value, $part)`
  itself.
  The part number is optional and defaults to 1, 2, 1, 2. When a specific part is requested, `result()` skips the other
  one and the run stops after the requested part is reported. Passing a closure, `self::result(fn () => ...)`, avoids
  computing a part that was not requested.

## Solutions

The class name is the title of the puzzle. Namespaces follow the folder: `Gklvns\AdventOfCode\Year<year>` is
`src/Year<year>/`.

<details>
<summary><strong>2026</strong> (12 days)</summary>

| Day | Class                                               | Parts |
|----:|-----------------------------------------------------|-------|
|   1 | `Gklvns\AdventOfCode\Year2026\DustyShed`            | 1, 2  |
|   2 | `Gklvns\AdventOfCode\Year2026\FulminatingFarmland`  | 1, 2  |
|   3 | `Gklvns\AdventOfCode\Year2026\FoggyForest`          | 1, 2  |
|   4 | `Gklvns\AdventOfCode\Year2026\PerilousPier`         | 1, 2  |
|   5 | `Gklvns\AdventOfCode\Year2026\RhythmicFactory`      | 1, 2  |
|   6 | `Gklvns\AdventOfCode\Year2026\ObscuredAirfield`     | 1, 2  |
|   7 | `Gklvns\AdventOfCode\Year2026\LavaFlows`            | 1, 2  |
|   8 | `Gklvns\AdventOfCode\Year2026\WordPass`             | 1, 2  |
|   9 | `Gklvns\AdventOfCode\Year2026\PeacefulParlor`       | 1, 2  |
|  10 | `Gklvns\AdventOfCode\Year2026\IcyExpanse`           | 1, 2  |
|  11 | `Gklvns\AdventOfCode\Year2026\SprawlingWarehouse`   | 1, 2  |
|  12 | `Gklvns\AdventOfCode\Year2026\UnfathomableWorkshop` | 1     |

</details>

<details>
<summary><strong>2025</strong> (12 days)</summary>

| Day | Class                                             | Parts |
|----:|---------------------------------------------------|-------|
|   1 | `Gklvns\AdventOfCode\Year2025\SecretEntrance`     | 1, 2  |
|   2 | `Gklvns\AdventOfCode\Year2025\GiftShop`           | 1, 2  |
|   3 | `Gklvns\AdventOfCode\Year2025\Lobby`              | 1, 2  |
|   4 | `Gklvns\AdventOfCode\Year2025\PrintingDepartment` | 1, 2  |
|   5 | `Gklvns\AdventOfCode\Year2025\Cafeteria`          | 1, 2  |
|   6 | `Gklvns\AdventOfCode\Year2025\TrashCompactor`     | 1, 2  |
|   7 | `Gklvns\AdventOfCode\Year2025\Laboratories`       | 1, 2  |
|   8 | `Gklvns\AdventOfCode\Year2025\Playground`         | 1, 2  |
|   9 | `Gklvns\AdventOfCode\Year2025\MovieTheater`       | 1, 2  |
|  10 | `Gklvns\AdventOfCode\Year2025\Factory`            | 1, 2  |
|  11 | `Gklvns\AdventOfCode\Year2025\Reactor`            | 1, 2  |
|  12 | `Gklvns\AdventOfCode\Year2025\ChristmasTreeFarm`  | 1     |

</details>

<details>
<summary><strong>2024</strong> (25 days)</summary>

| Day | Class                                                | Parts |
|----:|------------------------------------------------------|-------|
|   1 | `Gklvns\AdventOfCode\Year2024\HistorianHysteria`     | 1, 2  |
|   2 | `Gklvns\AdventOfCode\Year2024\RedNosedReports`       | 1, 2  |
|   3 | `Gklvns\AdventOfCode\Year2024\MullItOver`            | 1, 2  |
|   4 | `Gklvns\AdventOfCode\Year2024\CeresSearch`           | 1, 2  |
|   5 | `Gklvns\AdventOfCode\Year2024\PrintQueue`            | 1, 2  |
|   6 | `Gklvns\AdventOfCode\Year2024\GuardGallivant`        | 1, 2  |
|   7 | `Gklvns\AdventOfCode\Year2024\BridgeRepair`          | 1, 2  |
|   8 | `Gklvns\AdventOfCode\Year2024\ResonantCollinearity`  | 1, 2  |
|   9 | `Gklvns\AdventOfCode\Year2024\DiskFragmenter`        | 1, 2  |
|  10 | `Gklvns\AdventOfCode\Year2024\HoofIt`                | 1, 2  |
|  11 | `Gklvns\AdventOfCode\Year2024\PlutonianPebbles`      | 1, 2  |
|  12 | `Gklvns\AdventOfCode\Year2024\GardenGroups`          | 1, 2  |
|  13 | `Gklvns\AdventOfCode\Year2024\ClawContraption`       | 1, 2  |
|  14 | `Gklvns\AdventOfCode\Year2024\RestroomRedoubt`       | 1, 2  |
|  15 | `Gklvns\AdventOfCode\Year2024\WarehouseWoes`         | 1, 2  |
|  16 | `Gklvns\AdventOfCode\Year2024\ReindeerMaze`          | 1, 2  |
|  17 | `Gklvns\AdventOfCode\Year2024\ChronospatialComputer` | 1, 2  |
|  18 | `Gklvns\AdventOfCode\Year2024\RamRun`                | 1, 2  |
|  19 | `Gklvns\AdventOfCode\Year2024\LinenLayout`           | 1, 2  |
|  20 | `Gklvns\AdventOfCode\Year2024\RaceCondition`         | 1, 2  |
|  21 | `Gklvns\AdventOfCode\Year2024\KeypadConundrum`       | 1, 2  |
|  22 | `Gklvns\AdventOfCode\Year2024\MonkeyMarket`          | 1, 2  |
|  23 | `Gklvns\AdventOfCode\Year2024\LanParty`              | 1, 2  |
|  24 | `Gklvns\AdventOfCode\Year2024\CrossedWires`          | 1, 2  |
|  25 | `Gklvns\AdventOfCode\Year2024\CodeChronicle`         | 1     |

</details>

<details>
<summary><strong>2023</strong> (25 days)</summary>

| Day | Class                                                    | Parts |
|----:|----------------------------------------------------------|-------|
|   1 | `Gklvns\AdventOfCode\Year2023\Trebuchet`                 | 1, 2  |
|   2 | `Gklvns\AdventOfCode\Year2023\CubeConundrum`             | 1, 2  |
|   3 | `Gklvns\AdventOfCode\Year2023\GearRatios`                | 1, 2  |
|   4 | `Gklvns\AdventOfCode\Year2023\Scratchcards`              | 1, 2  |
|   5 | `Gklvns\AdventOfCode\Year2023\IfYouGiveASeedAFertilizer` | 1, 2  |
|   6 | `Gklvns\AdventOfCode\Year2023\WaitForIt`                 | 1, 2  |
|   7 | `Gklvns\AdventOfCode\Year2023\CamelCards`                | 1, 2  |
|   8 | `Gklvns\AdventOfCode\Year2023\HauntedWasteland`          | 1, 2  |
|   9 | `Gklvns\AdventOfCode\Year2023\MirageMaintenance`         | 1, 2  |
|  10 | `Gklvns\AdventOfCode\Year2023\PipeMaze`                  | 1, 2  |
|  11 | `Gklvns\AdventOfCode\Year2023\CosmicExpansion`           | 1, 2  |
|  12 | `Gklvns\AdventOfCode\Year2023\HotSprings`                | 1, 2  |
|  13 | `Gklvns\AdventOfCode\Year2023\PointOfIncidence`          | 1, 2  |
|  14 | `Gklvns\AdventOfCode\Year2023\ParabolicReflectorDish`    | 1, 2  |
|  15 | `Gklvns\AdventOfCode\Year2023\LensLibrary`               | 1, 2  |
|  16 | `Gklvns\AdventOfCode\Year2023\TheFloorWillBeLava`        | 1, 2  |
|  17 | `Gklvns\AdventOfCode\Year2023\ClumsyCrucible`            | 1, 2  |
|  18 | `Gklvns\AdventOfCode\Year2023\LavaductLagoon`            | 1, 2  |
|  19 | `Gklvns\AdventOfCode\Year2023\Aplenty`                   | 1, 2  |
|  20 | `Gklvns\AdventOfCode\Year2023\PulsePropagation`          | 1, 2  |
|  21 | `Gklvns\AdventOfCode\Year2023\StepCounter`               | 1, 2  |
|  22 | `Gklvns\AdventOfCode\Year2023\SandSlabs`                 | 1, 2  |
|  23 | `Gklvns\AdventOfCode\Year2023\ALongWalk`                 | 1, 2  |
|  24 | `Gklvns\AdventOfCode\Year2023\NeverTellMeTheOdds`        | 1, 2  |
|  25 | `Gklvns\AdventOfCode\Year2023\Snowverload`               | 1     |

</details>

<details>
<summary><strong>2022</strong> (25 days)</summary>

| Day | Class                                                 | Parts |
|----:|-------------------------------------------------------|-------|
|   1 | `Gklvns\AdventOfCode\Year2022\CalorieCounting`        | 1, 2  |
|   2 | `Gklvns\AdventOfCode\Year2022\RockPaperScissors`      | 1, 2  |
|   3 | `Gklvns\AdventOfCode\Year2022\RucksackReorganization` | 1, 2  |
|   4 | `Gklvns\AdventOfCode\Year2022\CampCleanup`            | 1, 2  |
|   5 | `Gklvns\AdventOfCode\Year2022\SupplyStacks`           | 1, 2  |
|   6 | `Gklvns\AdventOfCode\Year2022\TuningTrouble`          | 1, 2  |
|   7 | `Gklvns\AdventOfCode\Year2022\NoSpaceLeftOnDevice`    | 1, 2  |
|   8 | `Gklvns\AdventOfCode\Year2022\TreetopTreeHouse`       | 1, 2  |
|   9 | `Gklvns\AdventOfCode\Year2022\RopeBridge`             | 1, 2  |
|  10 | `Gklvns\AdventOfCode\Year2022\CathodeRayTube`         | 1, 2  |
|  11 | `Gklvns\AdventOfCode\Year2022\MonkeyInTheMiddle`      | 1, 2  |
|  12 | `Gklvns\AdventOfCode\Year2022\HillClimbingAlgorithm`  | 1, 2  |
|  13 | `Gklvns\AdventOfCode\Year2022\DistressSignal`         | 1, 2  |
|  14 | `Gklvns\AdventOfCode\Year2022\RegolithReservoir`      | 1, 2  |
|  15 | `Gklvns\AdventOfCode\Year2022\BeaconExclusionZone`    | 1, 2  |
|  16 | `Gklvns\AdventOfCode\Year2022\ProboscideaVolcanium`   | 1, 2  |
|  17 | `Gklvns\AdventOfCode\Year2022\PyroclasticFlow`        | 1, 2  |
|  18 | `Gklvns\AdventOfCode\Year2022\BoilingBoulders`        | 1, 2  |
|  19 | `Gklvns\AdventOfCode\Year2022\NotEnoughMinerals`      | 1, 2  |
|  20 | `Gklvns\AdventOfCode\Year2022\GrovePositioningSystem` | 1, 2  |
|  21 | `Gklvns\AdventOfCode\Year2022\MonkeyMath`             | 1, 2  |
|  22 | `Gklvns\AdventOfCode\Year2022\MonkeyMap`              | 1, 2  |
|  23 | `Gklvns\AdventOfCode\Year2022\UnstableDiffusion`      | 1, 2  |
|  24 | `Gklvns\AdventOfCode\Year2022\BlizzardBasin`          | 1, 2  |
|  25 | `Gklvns\AdventOfCode\Year2022\FullOfHotAir`           | 1     |

</details>

<details>
<summary><strong>2021</strong> (25 days)</summary>

| Day | Class                                                 | Parts |
|----:|-------------------------------------------------------|-------|
|   1 | `Gklvns\AdventOfCode\Year2021\SonarSweep`             | 1, 2  |
|   2 | `Gklvns\AdventOfCode\Year2021\Dive`                   | 1, 2  |
|   3 | `Gklvns\AdventOfCode\Year2021\BinaryDiagnostic`       | 1, 2  |
|   4 | `Gklvns\AdventOfCode\Year2021\GiantSquid`             | 1, 2  |
|   5 | `Gklvns\AdventOfCode\Year2021\HydrothermalVenture`    | 1, 2  |
|   6 | `Gklvns\AdventOfCode\Year2021\Lanternfish`            | 1, 2  |
|   7 | `Gklvns\AdventOfCode\Year2021\TheTreacheryOfWhales`   | 1, 2  |
|   8 | `Gklvns\AdventOfCode\Year2021\SevenSegmentSearch`     | 1, 2  |
|   9 | `Gklvns\AdventOfCode\Year2021\SmokeBasin`             | 1, 2  |
|  10 | `Gklvns\AdventOfCode\Year2021\SyntaxScoring`          | 1, 2  |
|  11 | `Gklvns\AdventOfCode\Year2021\DumboOctopus`           | 1, 2  |
|  12 | `Gklvns\AdventOfCode\Year2021\PassagePathing`         | 1, 2  |
|  13 | `Gklvns\AdventOfCode\Year2021\TransparentOrigami`     | 1, 2  |
|  14 | `Gklvns\AdventOfCode\Year2021\ExtendedPolymerization` | 1, 2  |
|  15 | `Gklvns\AdventOfCode\Year2021\Chiton`                 | 1, 2  |
|  16 | `Gklvns\AdventOfCode\Year2021\PacketDecoder`          | 1, 2  |
|  17 | `Gklvns\AdventOfCode\Year2021\TrickShot`              | 1, 2  |
|  18 | `Gklvns\AdventOfCode\Year2021\Snailfish`              | 1, 2  |
|  19 | `Gklvns\AdventOfCode\Year2021\BeaconScanner`          | 1, 2  |
|  20 | `Gklvns\AdventOfCode\Year2021\TrenchMap`              | 1, 2  |
|  21 | `Gklvns\AdventOfCode\Year2021\DiracDice`              | 1, 2  |
|  22 | `Gklvns\AdventOfCode\Year2021\ReactorReboot`          | 1, 2  |
|  23 | `Gklvns\AdventOfCode\Year2021\Amphipod`               | 1, 2  |
|  24 | `Gklvns\AdventOfCode\Year2021\ArithmeticLogicUnit`    | 1, 2  |
|  25 | `Gklvns\AdventOfCode\Year2021\SeaCucumber`            | 1     |

</details>

<details>
<summary><strong>2020</strong> (25 days)</summary>

| Day | Class                                                 | Parts |
|----:|-------------------------------------------------------|-------|
|   1 | `Gklvns\AdventOfCode\Year2020\ReportRepair`           | 1, 2  |
|   2 | `Gklvns\AdventOfCode\Year2020\PasswordPhilosophy`     | 1, 2  |
|   3 | `Gklvns\AdventOfCode\Year2020\TobogganTrajectory`     | 1, 2  |
|   4 | `Gklvns\AdventOfCode\Year2020\PassportProcessing`     | 1, 2  |
|   5 | `Gklvns\AdventOfCode\Year2020\BinaryBoarding`         | 1, 2  |
|   6 | `Gklvns\AdventOfCode\Year2020\CustomCustoms`          | 1, 2  |
|   7 | `Gklvns\AdventOfCode\Year2020\HandyHaversacks`        | 1, 2  |
|   8 | `Gklvns\AdventOfCode\Year2020\HandheldHalting`        | 1, 2  |
|   9 | `Gklvns\AdventOfCode\Year2020\EncodingError`          | 1, 2  |
|  10 | `Gklvns\AdventOfCode\Year2020\AdapterArray`           | 1, 2  |
|  11 | `Gklvns\AdventOfCode\Year2020\SeatingSystem`          | 1, 2  |
|  12 | `Gklvns\AdventOfCode\Year2020\RainRisk`               | 1, 2  |
|  13 | `Gklvns\AdventOfCode\Year2020\ShuttleSearch`          | 1, 2  |
|  14 | `Gklvns\AdventOfCode\Year2020\DockingData`            | 1, 2  |
|  15 | `Gklvns\AdventOfCode\Year2020\RambunctiousRecitation` | 1, 2  |
|  16 | `Gklvns\AdventOfCode\Year2020\TicketTranslation`      | 1, 2  |
|  17 | `Gklvns\AdventOfCode\Year2020\ConwayCubes`            | 1, 2  |
|  18 | `Gklvns\AdventOfCode\Year2020\OperationOrder`         | 1, 2  |
|  19 | `Gklvns\AdventOfCode\Year2020\MonsterMessages`        | 1, 2  |
|  20 | `Gklvns\AdventOfCode\Year2020\JurassicJigsaw`         | 1, 2  |
|  21 | `Gklvns\AdventOfCode\Year2020\AllergenAssessment`     | 1, 2  |
|  22 | `Gklvns\AdventOfCode\Year2020\CrabCombat`             | 1, 2  |
|  23 | `Gklvns\AdventOfCode\Year2020\CrabCups`               | 1, 2  |
|  24 | `Gklvns\AdventOfCode\Year2020\LobbyLayout`            | 1, 2  |
|  25 | `Gklvns\AdventOfCode\Year2020\ComboBreaker`           | 1     |

</details>

## Project layout

```
bin/console                    entry point
src/Command/RunCommand.php     the `run` command
src/TaskLocator.php            discovers the solutions of a year
src/Task.php                   base class of every solution
src/File.php, src/Math.php     helpers
src/Year<year>/                solutions, one class per day
data/<year>/<day>/             puzzle input and examples
```

## License

Licensed under the [GNU General Public License v3.0 or later](LICENSE) (`GPL-3.0-or-later`).
