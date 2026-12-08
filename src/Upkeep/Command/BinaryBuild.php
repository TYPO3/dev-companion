<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Upkeep\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Finder\Finder;
use TYPO3\DevCompanion\Paths;
use TYPO3\DevCompanion\Process\SystemRunner;
use TYPO3\DevCompanion\Upkeep\Voice;

/**
 * Builds the server into one file that needs no PHP on the machine.
 *
 * The file is a phar of the server and its production dependencies. With
 * `static-php-cli` it also becomes an executable: the phar is appended to a
 * statically linked PHP, so a client starts it like any other program.
 * Without `--spc` the command stops at the phar, which `php` runs.
 *
 * The extensions are the ones `composer.json` requires, and the ones those
 * dependencies and the server's own subprocess calls need on top of them.
 */
#[AsCommand(
    name: 'binary:build',
    description: 'build the server into one phar, and with static-php-cli into one executable',
)]
final class BinaryBuild
{
    private const EXTENSIONS = 'ctype,curl,dom,filter,iconv,mbstring,openssl,pcntl,phar,posix,simplexml,tokenizer,xml,xmlwriter,zlib';

    /** What the phar contains besides `src/` and the dependencies. */
    private const INCLUDED = [
        'bin/typo3-dev-companion',
        'composer.json',
        'composer.lock',
        'documentation/records/debrief.txt',
    ];

    public function __invoke(
        OutputInterface $output,
        #[Argument('where the build is made and the result is written')]
        string $into = '.build',
        #[Option('the static-php-cli executable that makes a binary of the phar; without it the build stops at the phar')]
        string $spc = '',
        #[Option('the PHP version the binary is built with')]
        string $php = '8.4',
    ): int {
        $root = Paths::root();
        $work = str_starts_with($into, '/') ? $into : $root . '/' . $into;
        $stage = $work . '/stage';

        Voice::heading($output, 'Stage the server');
        $this->stage($root, $stage);

        Voice::heading($output, 'Install the production dependencies');
        $installed = $this->run($output, ['composer', 'install', '--no-dev', '--optimize-autoloader', '--no-interaction', '--no-progress'], $stage);
        if ($installed === false) {
            return 1;
        }

        Voice::heading($output, 'Pack the phar');
        $phar = $work . '/typo3-dev-companion.phar';
        $packed = $this->run($output, [PHP_BINARY, '-d', 'phar.readonly=0', Paths::root() . '/bin/pack-phar.php', $stage, $phar]);
        if ($packed === false) {
            return 1;
        }
        Voice::ok($output, $phar);

        if ($spc === '') {
            Voice::note($output, 'No --spc given, so the build ends at the phar.');

            return 0;
        }

        return $this->binary($output, $spc, $php, $work, $phar);
    }

    private function binary(OutputInterface $output, string $spc, string $php, string $work, string $phar): int
    {
        Voice::heading($output, 'Build the static PHP');
        $directory = $work . '/spc';
        if (!is_dir($directory) && !mkdir($directory, 0o777, true) && !is_dir($directory)) {
            Voice::problem($output, 'Cannot create ' . $directory);

            return 2;
        }

        $steps = [
            [$spc, 'download', '--for-extensions=' . self::EXTENSIONS, '--with-php=' . $php, '--prefer-pre-built'],
            [$spc, 'build', self::EXTENSIONS, '--build-micro'],
            [$spc, 'micro:combine', $phar, '--output=' . $work . '/typo3-dev-companion'],
        ];
        foreach ($steps as $step) {
            if ($this->run($output, $step, $directory) === false) {
                return 1;
            }
        }

        Voice::ok($output, $work . '/typo3-dev-companion');

        return 0;
    }

    private function stage(string $root, string $stage): void
    {
        $this->run(null, ['rm', '-rf', $stage]);
        foreach (['src', 'knowledge', 'skills', 'documentation/images'] as $directory) {
            $finder = Finder::create()->files()->in($root . '/' . $directory)->ignoreDotFiles(false);
            if ($directory === 'src') {
                $finder->notPath('Upkeep');
            }
            foreach ($finder as $file) {
                $this->copy($file->getPathname(), $stage . '/' . $directory . '/' . $file->getRelativePathname());
            }
        }
        foreach (self::INCLUDED as $file) {
            $this->copy($root . '/' . $file, $stage . '/' . $file);
        }
    }

    private function copy(string $from, string $to): void
    {
        if (!is_dir(dirname($to)) && !mkdir(dirname($to), 0o777, true) && !is_dir(dirname($to))) {
            throw new \RuntimeException('Cannot create ' . dirname($to));
        }
        copy($from, $to);
    }

    /**
     * Runs one step and prints it in full where it fails.
     *
     * @param list<string> $command
     */
    private function run(?OutputInterface $output, array $command, ?string $directory = null): bool
    {
        if ($output !== null) {
            Voice::row($output, implode(' ', $command));
        }
        $result = (new SystemRunner())->run($command, $directory);
        if ($result['ok'] === false && $output !== null) {
            Voice::problem($output, trim($result['output'] . "\n" . $result['error']));
        }

        return $result['ok'];
    }
}
