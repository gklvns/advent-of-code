<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Command;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\PartDone;
use Gklvns\AdventOfCode\Task;
use Gklvns\AdventOfCode\TaskLocator;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\ConsoleOutputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Throwable;

#[AsCommand(name: 'run', description: 'Runs the solutions of a year, optionally of a single day and part.')]
final class RunCommand extends Command
{
    private const array PARTS = [1, 2];

    protected function configure(): void
    {
        $this
            ->addArgument('year', InputArgument::REQUIRED, 'Year to run, e.g. 2025')
            ->addArgument('day', InputArgument::OPTIONAL, 'Day to run (1-25); all available days when omitted')
            ->addArgument('part', InputArgument::OPTIONAL, 'Part to show (1 or 2); both parts when omitted')
            ->addOption('example', 'e', InputOption::VALUE_NONE, 'Use the example data instead of the puzzle input')
            ->setHelp(
                <<<'HELP'
                    Solutions are discovered in <info><year>/*.php</info>, data is read from <info>data/<year>/<day>/</info>.
                    
                      <info>%command.full_name% 2025</info>            every day of 2025 on input.txt
                      <info>%command.full_name% 2025 5</info>          day 5, both parts
                      <info>%command.full_name% 2025 5 2</info>        day 5, part 2 only
                      <info>%command.full_name% 2025 -e</info>         every day on example.txt
                    
                    Each day may have its own data. For a part, <info>input<part>.txt</info> / <info>example<part>.txt</info>
                    (e.g. example2.txt) is used when it exists, otherwise <info>input.txt</info> / <info>example.txt</info>.
                    Nothing needs to be configured: drop the files in the day's folder.
                    
                    Choosing a part skips the other part's <info>result()</info> and stops the run once the chosen part is reported.
                    HELP,
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io    = new SymfonyStyle($input, $output);
        $error = $output instanceof ConsoleOutputInterface ? $output->getErrorOutput() : $output;

        $year = $this->integer($input->getArgument('year'));
        $day  = $input->getArgument('day') === null ? null : $this->integer($input->getArgument('day'));
        $part = $input->getArgument('part') === null ? null : $this->integer($input->getArgument('part'));

        if ($year === null || $year < 2015) {
            $io->error('Year must be a number like 2025.');

            return Command::INVALID;
        }

        if ($day === null && $input->getArgument('day') !== null || $day !== null && ($day < 1 || $day > 25)) {
            $io->error('Day must be a number between 1 and 25.');

            return Command::INVALID;
        }

        if ($part === null && $input->getArgument('part') !== null || $part !== null && !in_array(
                $part,
                self::PARTS,
                true,
            )) {
            $io->error('Part must be 1 or 2.');

            return Command::INVALID;
        }

        $tasks = TaskLocator::find($year, $day);

        if ($tasks === []) {
            $io->error($day === null ? "No solutions found for $year." : "No solution found for $year day $day.");

            return Command::FAILURE;
        }

        $base   = $input->getOption('example') ? 'example' : 'input';
        $parts  = $part === null ? self::PARTS : [$part];
        $status = Command::SUCCESS;

        foreach ($tasks as $taskDay => $task) {
            /** @var class-string<Task> $task */
            foreach ($this->groupByFile($year, $taskDay, $base, $parts) as $file => $groupParts) {
                if (!is_file($file)) {
                    $error->writeln(
                        sprintf(
                            '<comment>Day %02d: %s not found, skipped.</comment>',
                            $taskDay,
                            substr($file, strlen(File::root()) + 1),
                        ),
                    );
                    $status = Command::FAILURE;

                    continue;
                }

                $status = $this->runTask($task, $file, $groupParts, $output, $error) ?: $status;
            }
        }

        return $status;
    }

    /**
     * Parts sharing a data file are solved by a single run of the task.
     *
     * @param int[] $parts
     *
     * @return array<string, int[]> Absolute file path => parts it serves.
     */
    private function groupByFile(int $year, int $day, string $base, array $parts): array
    {
        $groups = [];

        foreach ($parts as $part) {
            $file = File::path($year, $day, "$base$part.txt");

            if (!is_file($file)) {
                $file = File::path($year, $day, "$base.txt");
            }

            $groups[$file][] = $part;
        }

        return $groups;
    }

    /**
     * @param class-string<Task> $task
     * @param int[]              $parts
     */
    private function runTask(
        string $task,
        string $file,
        array $parts,
        OutputInterface $output,
        OutputInterface $error,
    ): int {
        $seen  = [];
        $start = microtime(true);

        $only = count($parts) === 1 ? $parts[0] : null;

        Task::listen(static function (int $day, int $part, string $result) use ($output, &$seen): void {
            $seen[] = $part;

            $output->writeln(sprintf('Day %02d (Part %d): %s', $day, $part, $result), OutputInterface::OUTPUT_RAW);
        }, $only);

        try {
            $task::run($file);
        } catch (PartDone) {
        } catch (Throwable $e) {
            $error->writeln(
                sprintf(
                    '<error>Day %02d failed: %s (%s:%d)</error>',
                    $task::day(),
                    $e->getMessage(),
                    basename($e->getFile()),
                    $e->getLine(),
                ),
            );

            return Command::FAILURE;
        } finally {
            Task::listen(null);
        }

        // A day with a single part is normal (e.g. day 12), only complain when that part was asked for explicitly.
        foreach (count($parts) === 1 ? array_diff($parts, $seen) : [] as $missing) {
            $error->writeln(sprintf('<comment>Day %02d has no Part %d.</comment>', $task::day(), $missing));
        }

        $error->writeln(
            sprintf('Day %02d took %.2fs', $task::day(), microtime(true) - $start),
            OutputInterface::VERBOSITY_VERBOSE,
        );

        return Command::SUCCESS;
    }

    private function integer(mixed $value): ?int
    {
        return is_string($value) && ctype_digit($value) ? (int) $value : null;
    }
}
