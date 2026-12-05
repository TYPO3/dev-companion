<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Server;

use Mcp\Server\Transport\StdioTransport;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Knowledge\Coverage;

/**
 * What `bin/typo3-dev-companion` runs.
 *
 * With no argument it speaks MCP over stdin and stdout, which is how a client
 * launches it. Everything else is somebody at a terminal, and a transport
 * started for them would look like a hang. So every other word ends in a
 * message and an exit code.
 *
 * This is also the one place that hands a working directory to `Instance`. The
 * client starts this process inside the session it works in, so an installation
 * found from it is the one under work. Nothing else may do it, `R-DIS-001`.
 */
final class Entrypoint
{
    /**
     * Set this to `off` and a stale publication goes into the report rather
     * than back in place.
     */
    public const REFRESH = 'TYPO3_DEV_COMPANION_SKILL_REFRESH';

    /** @param array<int, string> $arguments what the shell passed, without the binary */
    public static function run(array $arguments, string $binary = 'typo3-dev-companion'): int
    {
        $command = $arguments[0] ?? null;

        if (in_array($command, ['install', 'update'], true)) {
            return self::setUp($command, array_slice($arguments, 1), $binary);
        }

        if ($command === null) {
            Instance::discoverFrom(getcwd() ?: null);
            CodeAge::markStart();
            $refusal = PhpExtensions::refusal();
            if ($refusal !== null) {
                fwrite(STDERR, 'typo3-dev-companion: ' . $refusal . "\n");
            } else {
                Upstream::check();
            }
            if (Upstream::notice() !== '') {
                fwrite(STDERR, 'typo3-dev-companion: ' . Upstream::notice() . "\n");
            }
            $failed = Upstream::report()['reason'];
            if ($failed !== null) {
                fwrite(STDERR, 'typo3-dev-companion: the read of github.com/' . Upstream::REPOSITORY . ' failed. ' . $failed . "\n");
            }
            self::reportExclusionsThatTookNothingAway();
            $inRepository = self::startedInARepository();
            $outside = !$inRepository && Instance::describe() === null && !getenv(Instance::ROOT_VARIABLE);
            if ($outside) {
                fwrite(STDERR, 'typo3-dev-companion: started in ' . getcwd() . ', which lies in no repository, so no '
                    . 'project or installation is read. Pass targetVersion on every call, or set '
                    . Instance::ROOT_VARIABLE . ' to a project root in this server\'s entry.' . "\n");
            }
            Factory::create($inRepository ? self::refreshSkillsNobodyHasUpdated($binary) : '', $outside)
                ->run(new StdioTransport());

            return 0;
        }

        if (in_array($command, ['help', '--help', '-h'], true)) {
            fwrite(STDOUT, self::usage());

            return 0;
        }

        fwrite(STDERR, 'typo3-dev-companion: no such command "' . $command . "\".\n\n" . self::usage());

        return 2;
    }

    /**
     * An excluded name that took no tool away, said on stderr before the
     * transport starts.
     *
     * stdout is the protocol from the next line on, so stderr is the one
     * channel a started server has left. `src/bootstrap.php` says the other
     * startup problem there too. It is a warning and the server starts. The
     * list comes once out of an environment nobody validates it against. A name
     * gone stale under a rename would otherwise take every tool down with it,
     * `D-AUD-005`. The two reasons stand apart because what somebody has to
     * change differs, and `typo3_server_scope` says the same thing in-band.
     */
    private static function reportExclusionsThatTookNothingAway(): void
    {
        $unknown = ExcludedTools::unknown();
        if ($unknown !== []) {
            fwrite(STDERR, sprintf(
                'typo3-dev-companion: %s names %s, which this server does not offer, so %s excluded nothing. '
                . "typo3_server_scope lists the tools it does offer.\n",
                ExcludedTools::VARIABLE,
                implode(', ', $unknown),
                count($unknown) === 1 ? 'it' : 'they',
            ));
        }

        $offeredAnyway = ExcludedTools::offeredAnyway();
        if ($offeredAnyway !== []) {
            fwrite(STDERR, sprintf(
                'typo3-dev-companion: %s names %s, which this server offers whatever the variable says, so %s '
                . "excluded nothing. typo3_server_scope says which tools are really gone.\n",
                ExcludedTools::VARIABLE,
                implode(', ', $offeredAnyway),
                count($offeredAnyway) === 1 ? 'it' : 'they',
            ));
        }
    }

    /**
     * Whether the start directory is one `install` can serve.
     *
     * A client without a session directory starts the server in `/` or in a
     * home directory. There `install` would write into no project, so no skill
     * notice is due. Where nothing names a project either, the opening gives way
     * too, `D-DIS-033`. A record of `install` makes any directory one.
     */
    private static function startedInARepository(): bool
    {
        $start = getcwd() ?: '';
        if ($start === '' || !Installer::absent($start)) {
            return true;
        }
        for ($directory = $start; ; $directory = dirname($directory)) {
            if (file_exists($directory . '/.git') || is_file($directory . '/composer.json')) {
                return true;
            }
            if (dirname($directory) === $directory) {
                return false;
            }
        }
    }

    /**
     * The task skills in this project that are no longer the ones this server
     * publishes, put back. Said on both channels a server has at start.
     *
     * A server start is the one thing that happens in a project without a
     * decision by anybody, so it is what triggers the refresh, `D-DIS-021`.
     * stderr gets the long form for whoever is at the terminal. The
     * instructions get the one sentence the budget has room for, because the
     * client loaded its skills before this ran. A refresh that fails leaves the
     * notice as it was, because a write into somebody else's project may not
     * stop a server. The directory is the one this process started in, where
     * `install` writes and so where the record is. A project without a record
     * gets the notice that sends it to the skill resources, `D-DIS-034`. One
     * with a current record names where the skills are, `D-DIS-035`.
     */
    private static function refreshSkillsNobodyHasUpdated(string $binary): string
    {
        $project = getcwd() ?: '';
        if (Installer::absent($project)) {
            fwrite(STDERR, 'typo3-dev-companion: no task skills are installed in ' . $project
                . ', so the instructions send a session to the typo3://skill resources. '
                . 'Run typo3-dev-companion install there to put them in a client\'s listing.' . "\n");

            return Installer::ABSENT;
        }
        $outdated = Installer::outdated($project);
        if ($outdated === null) {
            return Installer::installedIn($project, Coverage::INSTRUCTIONS_BUDGET - mb_strlen(Coverage::instructions()));
        }
        fwrite(STDERR, 'typo3-dev-companion: ' . $outdated . "\n");

        if (!self::refreshIsWanted()) {
            return Installer::NOTICE;
        }

        try {
            $refreshed = (new Installer($project, $binary))->refresh();
        } catch (\RuntimeException $exception) {
            fwrite(STDERR, 'typo3-dev-companion: the refresh failed, so they are still stale: '
                . $exception->getMessage() . ".\n");

            return Installer::NOTICE;
        }

        fwrite(STDERR, "typo3-dev-companion: refreshed them.\n" . $refreshed . "\n");

        return Installer::REFRESHED;
    }

    /**
     * Whether a stale publication goes back in place or only into the report.
     *
     * Off is for whoever wants the copies in their project to move when they
     * say so and not before. A review of what a release changed, or a project
     * where the skills are part of a diff. The notice is what they keep.
     */
    private static function refreshIsWanted(): bool
    {
        $wanted = getenv(self::REFRESH) ?: '';

        return !in_array(strtolower(trim($wanted)), ['off', '0', 'false', 'no'], true);
    }

    /**
     * Writes the client configuration and the task skills into the directory
     * this ran in, which is the project under setup.
     *
     * @param array<int, string> $arguments
     */
    private static function setUp(string $command, array $arguments, string $binary): int
    {
        $directory = getcwd();
        if ($directory === false) {
            fwrite(STDERR, "typo3-dev-companion: cannot determine the current directory.\n");

            return 1;
        }

        // Both write into the directory they run in. So an argument they do not
        // know ends the run before the first write rather than being passed over.
        $agent = null;
        foreach ($arguments as $argument) {
            if (in_array($argument, ['--help', '-h'], true)) {
                fwrite(STDOUT, self::usage());

                return 0;
            }
            if (!str_starts_with($argument, '--agent=')) {
                fwrite(STDERR, 'typo3-dev-companion: ' . $command . ' takes no "' . $argument . "\".\n\n" . self::usage());

                return 2;
            }
            $agent = substr($argument, strlen('--agent='));
        }

        try {
            $installer = new Installer($directory, $binary);
            $message = $command === 'install'
                ? $installer->install($agent)
                : $installer->update($agent);
        } catch (\RuntimeException $exception) {
            fwrite(STDERR, 'typo3-dev-companion: ' . $exception->getMessage() . ".\n");

            return 1;
        }

        fwrite(STDOUT, $message . "\n");

        return 0;
    }

    private static function usage(): string
    {
        return "Usage: typo3-dev-companion [command]\n\n"
            . "With no command this speaks MCP over stdin and stdout, which is how a\n"
            . "client launches it. The commands below set that up, in the directory\n"
            . "they are run in.\n\n"
            . "  install [--agent=<client>]  Write the client configuration and the\n"
            . "                              task skills. Without --agent, the entry\n"
            . "                              in .mcp.json and the skills in\n"
            . "                              .agents/skills, which every client that\n"
            . "                              reads those two finds on its own.\n"
            . "  update [--agent=<client>]   Republish the skills and rewrite the\n"
            . "                              client entry, which a project that has\n"
            . "                              since required this server or gained a\n"
            . "                              DDEV configuration has outgrown.\n"
            . "                              Without --agent, for every client\n"
            . "                              installed here.\n"
            . "  help                        This text.\n\n"
            . 'Clients: ' . implode(', ', Installer::agents()) . "\n";
    }
}
