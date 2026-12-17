<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Server;

use Symfony\Component\Finder\Finder;
use TYPO3\DevCompanion\Installation\Typo3Cli;
use TYPO3\DevCompanion\Paths;

final class Installer
{
    private const SERVER = 'typo3-dev-companion';

    private const BASE = 'references/base.md';
    private const STATE_DIRECTORY = '.typo3-dev-companion';
    private const STATE = self::STATE_DIRECTORY . '/state.json';
    /**
     * The same fact as `outdated()` states, in the length the initialize
     * instructions have room for.
     *
     * Short because it competes for a budget that is already spent. What a
     * client keeps is 2048 characters, and the prefix that names excluded tools
     * can take most of what remains. `R-ANS-013` covers the whole assembly to
     * it. So this says the one thing somebody has to act on and leaves what
     * differs to the line on stderr, which no budget bounds.
     */
    public const NOTICE = 'The task skills installed in this project are stale; run typo3-dev-companion update. ';
    /**
     * What stands there instead where `install` never ran in the project. A
     * session has no typo3-* skill in its listing there, so the sentence sends
     * it to the resource that serves the same file, `D-DIS-034`.
     */
    public const ABSENT = 'No task skills are installed here; read the one typo3_task_guide names at typo3://skill/<name>/SKILL.md. ';
    /**
     * The same fact once the server has acted on it, in the same budget.
     *
     * What remains for the agent to do is not a command but a doubt. A skill it
     * loaded before this ran is the copy that was there. The client read that
     * directory when the session opened rather than now.
     */
    public const REFRESHED = 'The task skills here were stale and have just been refreshed; reload any you loaded. ';
    /**
     * What a directory this package writes says to git about itself. Everything
     * below it, this file included, so the directory is invisible and it needs
     * no line in anybody else's file.
     */
    private const IGNORE_ALL = "*\n";
    /**
     * The setup that names no client. The entry every client reads, and the
     * skills at the path the clients that agreed on one share. It is a client
     * of the installation like any other and the record treats it like one.
     * Only `--agent=` does not take it, because it is nobody's name.
     */
    private const GENERIC = 'generic';
    /** @var array{skills: string, mcp: array{format: string, path: string, key: string}} */
    private const GENERIC_DEFINITION = [
        'skills' => '.agents/skills',
        'mcp' => ['format' => 'json', 'path' => '.mcp.json', 'key' => 'mcpServers'],
    ];
    /**
     * What a client resolves to the project root in `command` and `args`, where
     * its own documentation says it resolves anything there at all.
     *
     * Two of the eleven do, and both spell it this way, `D-DIS-016`, with the
     * table in `documentation/usage/installing.rst`. It is the whole of what
     * makes a shareable entry possible. A plain relative path would resolve
     * against the working directory the client spawns the process in, which the
     * MCP specification does not define. `.mcp.json` has no such value even
     * though Claude Code expands one. `${CLAUDE_PROJECT_DIR}` is in the
     * spawned server's environment rather than in the client's own.
     */
    private const WORKSPACE = '${workspaceFolder}';
    /**
     * Where Antigravity loads a project plugin from. Its MCP entry starts the
     * server in this directory unless the entry names a `cwd`, `D-DIS-032`.
     */
    private const PLUGIN = '.agents/plugins/' . self::SERVER;
    /** @var array<string, array{skills: string, mcp?: array{format: string, path: string, key: string, shape?: string, root?: string}}> */
    private const AGENTS = [
        'amp' => [
            'skills' => '.agents/skills',
            'mcp' => ['format' => 'json', 'path' => '.amp/settings.json', 'key' => 'amp.mcpServers'],
        ],
        'junie' => [
            'skills' => '.junie/skills',
            'mcp' => ['format' => 'json', 'path' => '.junie/mcp/mcp.json', 'key' => 'mcpServers'],
        ],
        'cursor' => [
            'skills' => '.cursor/skills',
            'mcp' => [
                'format' => 'json',
                'path' => '.cursor/mcp.json',
                'key' => 'mcpServers',
                'root' => self::WORKSPACE,
            ],
        ],
        'claude' => [
            'skills' => '.claude/skills',
            'mcp' => ['format' => 'json', 'path' => '.mcp.json', 'key' => 'mcpServers'],
        ],
        'codex' => [
            'skills' => '.agents/skills',
            'mcp' => ['format' => 'toml', 'path' => '.codex/config.toml', 'key' => 'mcp_servers'],
        ],
        'copilot' => [
            'skills' => '.github/skills',
            'mcp' => [
                'format' => 'json',
                'path' => '.vscode/mcp.json',
                'key' => 'servers',
                'root' => self::WORKSPACE,
            ],
        ],
        'factory' => [
            'skills' => '.factory/skills',
            'mcp' => [
                'format' => 'json',
                'path' => '.factory/mcp.json',
                'key' => 'mcpServers',
                'shape' => 'stdio',
            ],
        ],
        'kiro' => [
            'skills' => '.kiro/skills',
            'mcp' => ['format' => 'json', 'path' => '.kiro/settings/mcp.json', 'key' => 'mcpServers'],
        ],
        'opencode' => [
            'skills' => '.agents/skills',
            'mcp' => ['format' => 'json', 'path' => 'opencode.json', 'key' => 'mcp', 'shape' => 'opencode'],
        ],
        // A workspace plugin rather than `.agents/mcp_config.json`, which the
        // client reads too. The plugin is a directory this package writes whole,
        // so it ignores itself and the absolute `cwd` never reaches a commit.
        'antigravity' => [
            'skills' => '.agents/skills',
            'mcp' => [
                'format' => 'json',
                'path' => self::PLUGIN . '/mcp_config.json',
                'key' => 'mcpServers',
                'shape' => 'antigravity',
            ],
        ],
        'zed' => [
            'skills' => '.agents/skills',
            'mcp' => ['format' => 'json', 'path' => '.zed/settings.json', 'key' => 'context_servers'],
        ],
        'pi' => ['skills' => '.pi/skills'],
        'grok' => [
            'skills' => '.grok/skills',
            'mcp' => ['format' => 'toml', 'path' => '.grok/config.toml', 'key' => 'mcp_servers'],
        ],
    ];
    /**
     * What the client still needs before a caller can call a tool in the entry
     * just written, said beside the line that reports the entry.
     *
     * The file alone registers the server with nothing. A client that scopes
     * project servers behind an approval has not heard the question yet. A
     * session that was already open at the write runs against the configuration
     * it started with. Both end with an entry that is entirely correct and no
     * tool in the session, which is where two sessions in one project went.
     * Which of the two applies is the client's property and not this package's.
     * So it stands per client and at the terminal, because the person who can
     * finish the install looks at one at that moment.
     *
     * Each line is what that client's own documentation says, read on
     * 2026-08-02 and sourced per client in
     * `documentation/usage/installing.rst`. A client whose documentation does
     * not answer says that rather than the likely answer. Somebody who cannot
     * check the sentence acts on it, and there a guess looks the same as a
     * fact. The two clients that need nothing say that too. "Nothing remains"
     * is the answer a reader most needs to trust.
     *
     * @var array<string, string>
     */
    private const REMAINING = [
        self::GENERIC => '.mcp.json is read by more than one client and what is left is each '
            . 'one\'s own; install --agent=<client> says it for that client. Claude Code, which '
            . 'reads this file at project scope, reads it when a session starts and asks you to '
            . 'approve a project server the first time it sees one.',
        'claude' => 'Claude Code reads .mcp.json when a session starts, so a session that was '
            . 'already open does not have this entry yet, and it asks you to approve a project '
            . 'server the first time it sees one: approve at that prompt or in /mcp, and run '
            . 'claude mcp reset-project-choices if it was once refused.',
        'amp' => 'Amp requires a workspace server in .amp/settings.json to be approved before it '
            . 'runs: approve at the prompt when it is first detected, or run '
            . 'amp mcp approve typo3-dev-companion. amp mcp doctor names one still awaiting it.',
        'copilot' => 'VS Code asks you to confirm that you trust a workspace server before it '
            . 'starts it, so start it from the MCP view and confirm there. chat.mcp.autoStart, '
            . 'still experimental, restarts it when this file changes.',
        'cursor' => 'Cursor lists servers under Customize, where one can be toggled off, and asks '
            . 'for approval before using an MCP tool. Its documentation does not say whether a '
            . 'window that was already open reads a new .cursor/mcp.json, so check that list.',
        'junie' => 'Junie enables a server imported from .junie/mcp/mcp.json by default. Its '
            . 'documentation does not say whether an IDE that was already open reads a new one; '
            . 'the list is Settings | Tools | Junie | MCP Settings.',
        'codex' => 'Codex reads MCP servers from a project .codex/config.toml in trusted projects '
            . 'only, so answer the trust prompt for this directory. Its documentation does not say '
            . 'whether a running session reads the file again; codex mcp list reports what it has.',
        'factory' => 'Droid reloads when an mcp.json changes, so this server is available '
            . 'immediately and nothing is left here. Each of its tools is approved on first use, '
            . 'and droid mcp permissions keeps that approval.',
        'kiro' => 'Kiro applies a saved mcp.json and reconnects the server, so nothing is left '
            . 'here. A tool that autoApprove does not name is still asked about on the call.',
        'opencode' => 'opencode.json switches a server off with enabled: false, which this entry '
            . 'does not. Its documentation does not say whether a session that was already open '
            . 'reads the file again.',
        'zed' => 'Zed reads MCP servers from a project .zed/settings.json, but every worktree '
            . 'starts in Restricted Mode, where those settings are not applied and no server is '
            . 'started: trust this directory at the exclamation mark in the title bar, or with '
            . 'workspace::ToggleWorktreeSecurity. Whether a window that was already open reads '
            . 'the file again is not documented.',
        'antigravity' => 'Antigravity loads a plugin from .agents/plugins in the project it works in. '
            . 'The entry names this directory as its cwd and the plugin directory ignores itself in git. '
            . 'Its documentation does not say whether a session that was already open reads a new '
            . 'plugin; /mcp lists the servers it has.',
        'grok' => 'Grok reads mcp_servers from a project .grok/config.toml, walking up to the git '
            . 'root. Its documentation does not say whether a running session reads the file '
            . 'again; grok mcp doctor reports what it has.',
    ];

    public function __construct(
        private readonly string $project,
        private readonly string $entrypoint,
    ) {}

    /**
     * The skills this server publishes, which is also where a skill starts to
     * exist for its readers. `knowledge/task-intents.json` routes a task to the
     * skill that covers it, and a name this does not contain is one nobody can
     * load.
     *
     * It is the directory rather than a list beside it. A list is a second
     * place the same fact lives, and the two disagree in the direction nobody
     * notices. So a skill exists for its readers as soon as its directory does,
     * `D-SKL-087`. Sorted, because it goes into
     * `.typo3-dev-companion/state.json` and a listing whose order moved would
     * read as a change.
     *
     * @return array<int, string>
     */
    public static function skills(): array
    {
        $skills = [];
        foreach (Finder::create()->directories()->in(Paths::root() . '/skills')->depth(0)->sortByName() as $skill) {
            if (is_file($skill->getPathname() . '/SKILL.md')) {
                $skills[] = $skill->getFilename();
            }
        }

        return $skills;
    }

    /**
     * What a publication of this set would write, as one string.
     *
     * The record contains the names of the published set, and a name is what does
     * not move on a rewrite of a skill. A body edited in this package leaves a
     * project with the old workflow under the current name. Every listing on
     * both sides keeps to the same twelve words. So the record contains this
     * beside them. A run that finds it different from what the package would
     * write now is the run that says so.
     *
     * It covers what decides the published bytes. Each skill's own files, and
     * `skills/base.md`, which goes into every one of them as a copy. The
     * `.gitignore` each published directory has is a constant of this class
     * and moves only when this class does.
     */
    public static function digest(): string
    {
        $digest = hash_init('sha256');
        hash_update_file($digest, Paths::root() . '/skills/' . basename(self::BASE));
        foreach (self::skills() as $skill) {
            hash_update($digest, "\0" . $skill . "\0");
            foreach (Finder::create()->files()->in(Paths::root() . '/skills/' . $skill)->sortByName() as $file) {
                hash_update($digest, $file->getRelativePathname() . "\0");
                hash_update_file($digest, $file->getPathname());
            }
        }

        return hash_final($digest);
    }

    /**
     * Whether what a project has is what this server publishes now, said as the
     * line somebody can act on. Null where there is nothing to say.
     *
     * A published skill is a copy, so it goes stale the moment this package
     * moves and nothing on either side notices. The client loads the file it
     * finds, and a tool name renamed since fails at the call rather than at the
     * load. The record is what this reads, so a project this package never
     * installed into is silent rather than wrong. Two things make it speak. A
     * skills directory that no longer contains what went there (`R-DIS-024` has
     * those ignore themselves). And a digest that no longer matches, which a
     * record from before the digest existed counts as.
     */
    /**
     * What stands there where `install` recorded some clients. A session cannot
     * tell which client it runs in, and neither can the server. So the
     * sentence names the directories that contain the skills, and sends every
     * other client to the resource, `D-DIS-035`.
     */
    public static function installedIn(string $project, int $room = PHP_INT_MAX): string
    {
        $directories = array_values(array_unique(array_map(
            static fn(string $agent): string => (self::AGENTS[$agent] ?? self::GENERIC_DEFINITION)['skills'],
            self::readState($project)['agents'],
        )));

        return $directories === [] ? '' : self::installedNotice($directories, $room);
    }

    /**
     * The names are the useful form and the one that does not fit every time,
     * and a client cuts what passes the budget without a word — `D-ANS-004`.
     *
     * @param array<int, string> $directories
     */
    public static function installedNotice(array $directories, int $room): string
    {
        $rest = ' Another client reads typo3://skill/<name>/SKILL.md. ';
        $named = 'Task skills are installed in ' . implode(', ', $directories) . ' here.' . $rest;

        return mb_strlen($named) <= $room ? $named : 'Task skills are installed here.' . $rest;
    }

    /** Whether `install` never recorded a client or a skill in the project. */
    public static function absent(string $project): bool
    {
        $state = self::readState($project);

        return $state['agents'] === [] && $state['skills'] === [];
    }

    public static function outdated(string $project): ?string
    {
        if (self::absent($project)) {
            return null;
        }
        $state = self::readState($project);

        $reasons = [];
        foreach (self::unpublished($project, $state) as $path) {
            $reasons[] = 'nothing is published at ' . $path;
        }
        if ($state['digest'] === '') {
            $reasons[] = 'the record predates this check and says nothing about what was published';
        } elseif ($state['digest'] !== self::digest()) {
            $reasons[] = 'this server publishes something other than what was published here';
        }
        if ($reasons === []) {
            return null;
        }

        return 'the task skills in this project are not the ones this server publishes now — '
            . implode('; ', $reasons) . '. Run typo3-dev-companion update.';
    }

    /**
     * The skills directories a recorded client reads that no longer contain what
     * went into them.
     *
     * One `is_dir` per recorded skill rather than a comparison of what is in
     * it. The question here is whether the publication is still there at all,
     * and what its files say is the digest's half.
     *
     * @param array{skills: list<string>, agents: list<string>, digest: string} $state
     * @return list<string>
     */
    private static function unpublished(string $project, array $state): array
    {
        $unpublished = [];
        foreach ($state['agents'] as $agent) {
            $path = self::definition($agent)['skills'];
            if (in_array($path, $unpublished, true)) {
                continue;
            }
            foreach ($state['skills'] as $skill) {
                if (!is_dir($project . '/' . $path . '/' . $skill)) {
                    $unpublished[] = $path;

                    break;
                }
            }
        }

        return $unpublished;
    }

    /**
     * Which of the named skills a project contains an older copy of, in the order
     * of the ask.
     *
     * `outdated()` answers for the publication and goes out once, before any
     * task. A session gets a skill name at the moment it is about to load the
     * file. That is the last thing this server controls (`D-SKL-086`). So this
     * compares the copy rather than the record. What a project has on disk
     * against what this package would write there now. That is the one read
     * that survives a record from an older release.
     *
     * Silent where nothing went out, for `outdated()`'s reason. A project this
     * package never installed into is not behind on anything.
     *
     * @param array<int, string> $skills
     * @return array<int, string>
     */
    public static function behind(string $project, array $skills): array
    {
        $state = self::readState($project);
        $published = $state['skills'];
        if ($published === []) {
            return [];
        }

        $paths = [];
        foreach ($state['agents'] as $agent) {
            $paths[] = self::definition($agent)['skills'];
        }
        $behind = [];
        foreach ($skills as $skill) {
            if (!in_array($skill, $published, true) || !is_dir(Paths::root() . '/skills/' . $skill)) {
                continue;
            }
            foreach (array_unique($paths) as $path) {
                $copy = $project . '/' . $path . '/' . $skill;
                if (is_dir($copy) && self::publishedDigest($copy) !== self::skillDigest($skill)) {
                    $behind[] = $skill;

                    break;
                }
            }
        }

        return $behind;
    }

    /**
     * What a publication of one skill would write, as one string.
     *
     * The base is the copy's rather than the skill's own, because that is what
     * lands there. The `.gitignore` stays out of both sides, because it is a
     * constant of this class and moves only when this class does.
     */
    private static function skillDigest(string $skill): string
    {
        $digest = hash_init('sha256');
        foreach (Finder::create()->files()->in(Paths::root() . '/skills/' . $skill)->sortByName() as $file) {
            $name = $file->getRelativePathname();
            if ($name === self::BASE) {
                continue;
            }
            hash_update($digest, $name . "\0");
            hash_update_file($digest, $file->getPathname());
        }
        hash_update($digest, self::BASE . "\0");
        hash_update_file($digest, Paths::root() . '/skills/' . basename(self::BASE));

        return hash_final($digest);
    }

    /**
     * The same read of a published copy, which has a `.gitignore` the
     * source has not.
     */
    private static function publishedDigest(string $copy): string
    {
        $digest = hash_init('sha256');
        $files = [];
        foreach (Finder::create()->files()->ignoreDotFiles(false)->in($copy)->sortByName() as $file) {
            if ($file->getRelativePathname() !== '.gitignore') {
                $files[$file->getRelativePathname()] = $file->getPathname();
            }
        }
        ksort($files);
        $base = $files[self::BASE] ?? null;
        unset($files[self::BASE]);
        foreach ($files as $name => $path) {
            hash_update($digest, $name . "\0");
            hash_update_file($digest, $path);
        }
        hash_update($digest, self::BASE . "\0");
        if ($base !== null) {
            hash_update_file($digest, $base);
        }

        return hash_final($digest);
    }

    /**
     * The clients `--agent=` accepts, for the entrypoint's own help.
     *
     * @return array<int, string>
     */
    public static function agents(): array
    {
        return array_keys(self::AGENTS);
    }

    public function install(?string $agent): string
    {
        return $this->setUp([$agent ?? self::GENERIC], true);
    }

    /**
     * Bring the clients installed here up to date.
     *
     * Without an agent that is every client `.typo3-dev-companion/state.json`
     * records. More than one usually works on a project, and their names one at
     * a time meant a memory of which of them the project had. A project with
     * nothing installed hears so and is not a failure. This is the command a
     * project wires into Composer's `post-update-cmd`, where a non-zero exit
     * fails the whole run (`R-DIS-024`, `D-DIS-014`).
     */
    public function update(?string $agent): string
    {
        $update = $agent !== null ? [$agent] : self::readState($this->project)['agents'];
        if ($update === []) {
            return 'Nothing is installed here, so there is nothing to update. Run install, or '
                . 'install --agent=<client> for a client of its own.';
        }

        return $this->setUp($update, true);
    }

    /**
     * Publish again what the record says went out here, and touch nothing else.
     *
     * The copies go stale on every release and the answer was always a command
     * somebody had to run. `D-DIS-014` chose the Composer hook, and its second
     * **Wrong if** is this machine. A standalone checkout moves without any
     * `composer update`, so the hook never fires and whoever happens to be at
     * the terminal reads the notice. What runs unattended in every project is a
     * server start, and this is what it does there, `D-DIS-021`.
     *
     * It adds nothing. The clients are the recorded ones and no client entry
     * goes out. This only puts back what an explicit `install` already asked
     * for. A project with no record stays untouched, as it was.
     */
    public function refresh(): string
    {
        return $this->setUp(self::readState($this->project)['agents'], false);
    }

    /**
     * What both commands do, for the clients they got.
     *
     * They are the same work. The entry each client reads, the skills at the
     * path it reads them from, and the record of both. `install` names one
     * client, `update` the ones already on record. The entry goes out on
     * either, because what belongs in it is a property of the project rather
     * than of the run. A project that required this server after its first
     * install needs a different entry than the one that is there. So does one
     * that gained a DDEV configuration since. An update that only checked it
     * left the project with a message and no command that would fix it.
     * `install` refuses an entry it did not just write.
     *
     * `$entries` is false for the one caller that is not a command somebody
     * typed. `refresh()` publishes drifted copies again and leaves the client
     * configuration alone. An entry goes out where somebody asked for a client
     * and never where a server merely started.
     *
     * @param list<string> $names
     */
    private function setUp(array $names, bool $entries): string
    {
        $state = self::readState($this->project);

        $messages = [];
        $published = [];
        foreach ($names as $name) {
            $definition = self::definition($name);
            if ($entries && isset($definition['mcp'])) {
                $messages[] = $this->installAgentConfiguration($name, $definition['mcp']);
            }
            // Clients that share a skills directory — .agents/skills is four of
            // them — are one publication, not four identical ones.
            if (in_array($definition['skills'], $published, true)) {
                continue;
            }
            $published[] = $definition['skills'];
            $messages[] = $this->publishSkills($definition['skills'], $state['skills']);
        }

        return implode("\n", $this->record($state, $names, $messages));
    }

    /**
     * What the run leaves behind: the clients installed here, in the directory
     * that ignores itself.
     *
     * The record goes out once per run rather than per client, because it is
     * one file for the whole project. A write inside the loop would let the
     * first client of a run decide what the second one sees.
     *
     * @param array{skills: list<string>, agents: list<string>, digest: string} $state
     * @param list<string> $installed
     * @param list<string> $messages
     * @return list<string>
     */
    private function record(array $state, array $installed, array $messages): array
    {
        $agents = array_values(array_unique([...$state['agents'], ...$installed]));
        sort($agents);
        $this->writeJson($this->project . '/' . self::STATE, [
            'version' => 1,
            'agents' => $agents,
            'skills' => self::skills(),
            // What the names cannot say: which version of them is down there.
            'digest' => self::digest(),
        ]);
        $this->write($this->project . '/' . self::STATE_DIRECTORY . '/.gitignore', self::IGNORE_ALL);

        return $messages;
    }

    /**
     * What to write for a name the project recorded, which is a client's or the
     * one the generic setup goes by.
     *
     * @return array{skills: string, mcp?: array{format: string, path: string, key: string, shape?: string, root?: string}}
     */
    private static function definition(string $name): array
    {
        return $name === self::GENERIC ? self::GENERIC_DEFINITION : self::agent($name);
    }

    /** @return array{skills: string, mcp?: array{format: string, path: string, key: string, shape?: string, root?: string}} */
    private static function agent(string $agent): array
    {
        if (!isset(self::AGENTS[$agent])) {
            throw new \RuntimeException(
                'unsupported agent "' . $agent . '"; supported: ' . implode(', ', array_keys(self::AGENTS)),
            );
        }

        return self::AGENTS[$agent];
    }

    /** @param array{format: string, path: string, key: string, shape?: string, root?: string} $mcp */
    private function installAgentConfiguration(string $agent, array $mcp): string
    {
        $written = $mcp['format'] === 'toml'
            ? $this->installTomlConfiguration($mcp['path'], $mcp['key'])
            : $this->installJsonConfiguration($agent, $mcp);
        $plugin = ($mcp['shape'] ?? null) === 'antigravity';
        if ($plugin) {
            $this->writePlugin();
        }

        return $written . $this->remaining($agent, $mcp['root'] ?? null, $plugin);
    }

    /**
     * The manifest that makes the directory a plugin, and the line that keeps
     * it out of git. `name` is the one field the CLI requires.
     */
    private function writePlugin(): void
    {
        $directory = $this->project . '/' . self::PLUGIN;
        $this->writeJson($directory . '/plugin.json', [
            '$schema' => 'https://antigravity.google/schemas/v1/plugin.json',
            'name' => self::SERVER,
            'description' => Factory::SERVER_DESCRIPTION,
        ]);
        $this->write($directory . '/.gitignore', self::IGNORE_ALL);
    }

    /**
     * That the entry just written is true on this machine and nowhere else.
     *
     * Every file it goes into has its own client's documentation as the shared,
     * committed one. The command in this entry is an absolute host path. So it
     * stands as a line rather than a fix, and where the person who can act on
     * it looks.
     *
     * Two things spare a client the sentence, both with a path the project can
     * share instead of the host path. `ddev exec`, and a client that resolves
     * `self::WORKSPACE`. Where neither is available nothing else can go out, so
     * this is the answer rather than the fallback. `D-DIS-016` is the read, per
     * client.
     */
    private const HOST_SPECIFIC = 'The command in this entry is this checkout\'s absolute path, valid on '
        . 'this machine only, while the file it is in is the one that client documents as shared and '
        . 'committed. Add it to the project\'s .gitignore, or let each person run this install.';

    /**
     * The step left, indented under the entry it belongs to.
     *
     * Under, rather than as a line of its own. The run writes an entry per
     * client, and a sentence about one of them afloat among nine successes
     * would have to name which. It stands on every run and not only on the run
     * that wrote the file. What remains is a property of the client and the
     * session, and neither changes when this command finds the entry already
     * correct.
     */
    private function remaining(string $agent, ?string $root, bool $ignored): string
    {
        $hostSpecific = !$ignored && $this->hostSpecific($root);
        $lines = array_filter([self::REMAINING[$agent] ?? '', $hostSpecific ? self::HOST_SPECIFIC : '']);

        return implode('', array_map(
            static fn(string $line): string => "\n  " . wordwrap($line, 74, "\n  "),
            $lines,
        ));
    }

    /**
     * Whether the entry names this checkout rather than a path inside the
     * project.
     *
     * Read off the written entry rather than off the conditions that decided
     * it, so the sentence and the entry cannot come apart. A client that gains
     * a shareable shape stops to hear "ignore the file" in the same edit.
     */
    private function hostSpecific(?string $root): bool
    {
        return $this->startedBy($root) === $this->hostEntry();
    }

    /**
     * The entry that starts this very file on the host.
     *
     * A static binary is the executable itself, so it takes no `php` before it.
     *
     * @return array{command: string, args: list<string>}
     */
    private function hostEntry(): array
    {
        return Paths::isStaticBinary()
            ? ['command' => $this->entrypoint, 'args' => []]
            : ['command' => 'php', 'args' => [$this->entrypoint]];
    }

    /** @param array{format: string, path: string, key: string, shape?: string, root?: string} $mcp */
    private function installJsonConfiguration(string $agent, array $mcp): string
    {
        $relativePath = $mcp['path'];
        $key = $mcp['key'];
        $path = $this->project . '/' . $relativePath;
        $configuration = $agent === 'opencode' ? ['$schema' => 'https://opencode.ai/config.json'] : [];
        if (is_file($path)) {
            try {
                $decoded = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
            } catch (\JsonException $exception) {
                throw new \RuntimeException($relativePath . ' is not valid JSON: ' . $exception->getMessage());
            }
            if (!is_array($decoded)) {
                throw new \RuntimeException($relativePath . ' must contain a JSON object');
            }
            $configuration = $decoded;
        }

        $target = & $configuration;
        foreach (explode('.', $key) as $segment) {
            $target[$segment] ??= [];
            if (!is_array($target[$segment])) {
                throw new \RuntimeException($key . ' in ' . $relativePath . ' must be an object');
            }
            $target = & $target[$segment];
        }

        $existing = $target[self::SERVER] ?? null;
        if ($existing !== null && !$this->namesThisServer($this->commandWords($existing))) {
            throw new \RuntimeException(
                $relativePath . ' already has a different typo3-dev-companion server; refusing to replace it',
            );
        }
        $target[self::SERVER] = $this->jsonServer($mcp['shape'] ?? null, $mcp['root'] ?? null)
            + $this->keptFromBefore($existing);

        return $this->message($this->writeJson($path, $configuration), $path);
    }

    /**
     * What an entry already there keeps: every field this package does not
     * write itself.
     *
     * The command and the shape around it are a property of the project and go
     * out afresh on every run. The rest is the caller's, and `env` is why this
     * exists. A `TYPO3_DEV_COMPANION_EXCLUDE_TOOLS` in the entry by hand
     * vanished under the next install, `D-AUD-005`.
     *
     * @return array<array-key, mixed>
     */
    private function keptFromBefore(mixed $existing): array
    {
        if (!is_array($existing)) {
            return [];
        }

        return array_diff_key($existing, array_flip(['type', 'command', 'args', 'enabled']));
    }

    /**
     * Whether the entry that is already there is this server's.
     *
     * That is the line between an entry this installer may rewrite and one it
     * must leave alone. It runs at the started server rather than at the exact
     * command. Which command starts this server is a property of the project,
     * and it changes when the project requires the package or gains a DDEV
     * configuration. An entry that names something else is somebody's own and
     * meets a refusal, whatever key it sits under.
     *
     * @param list<string> $words
     */
    private function namesThisServer(array $words): bool
    {
        foreach ($words as $word) {
            if (basename($word) === self::SERVER) {
                return true;
            }
        }

        return false;
    }

    /**
     * The command an entry starts, as words: the command and its arguments,
     * whichever of the two shapes the client writes them in.
     *
     * @return list<string>
     */
    private function commandWords(mixed $entry): array
    {
        $words = [];
        foreach (['command', 'args'] as $field) {
            $value = is_array($entry) ? ($entry[$field] ?? null) : null;
            foreach (is_array($value) ? $value : [$value] as $word) {
                if (is_string($word)) {
                    $words[] = $word;
                }
            }
        }

        return $words;
    }

    /**
     * Antigravity starts a plugin's server in the plugin directory and
     * documents no variable for the project, so its entry names the project
     * root as its documented `cwd`.
     *
     * @return array{type: string, command: string, args: list<string>}
     *     |array{type: string, enabled: bool, command: list<string>}
     *     |array{command: string, args: list<string>, cwd: string}
     */
    private function jsonServer(?string $shape = null, ?string $root = null): array
    {
        ['command' => $command, 'args' => $args] = $this->startedBy($root);
        if ($shape === 'opencode') {
            return ['type' => 'local', 'enabled' => true, 'command' => [$command, ...$args]];
        }
        if ($shape === 'antigravity') {
            return ['command' => $command, 'args' => $args, 'cwd' => $this->project];
        }

        return ['type' => 'stdio', 'command' => $command, 'args' => $args];
    }

    /**
     * What starts this server for one client, and the only place that decides
     * the path in an entry.
     *
     * Three shapes, in the order they are available. A project that neither
     * depends on this server nor is its checkout has none of the first two. No
     * path inside it names a checkout somewhere else, so the host path is the
     * only one that exists there.
     *
     * DDEV comes before the variable because it is not only a way to name the
     * path. The entry has to start the container's PHP, which sees the project
     * directory rather than the host. A `${...}` expanded to a host path would
     * name a directory that container has never had. The launcher sits in
     * front of `ddev exec` for the stream's sake — `D-DIS-037`.
     *
     * @param ?string $root what this client resolves to the project root, null
     *     where its documentation says it resolves nothing there
     * @return array{command: string, args: list<string>}
     */
    private function startedBy(?string $root): array
    {
        $installed = $this->installedEntrypoint();
        if ($installed === null) {
            return $this->hostEntry();
        }
        if (is_file($this->project . '/.ddev/config.yaml')) {
            // Windows has no `sh` to rely on, and nobody measured a launcher there.
            return PHP_OS_FAMILY === 'Windows'
                ? ['command' => 'ddev', 'args' => ['exec', 'php', $installed]]
                : ['command' => 'sh', 'args' => [dirname($installed) . '/' . self::SERVER . '-ddev', $installed]];
        }
        if ($root !== null) {
            return ['command' => 'php', 'args' => [$root . '/' . $installed]];
        }

        return $this->hostEntry();
    }

    /**
     * This server's entrypoint inside the project, relative to its root.
     *
     * A DDEV project starts through the container PHP, which sees the project
     * directory rather than the host. So the path stands relative to the root:
     * at the bin directory the project declares rather than at `vendor/bin`
     * (`R-DIS-015`), or at `bin/` where the project is this checkout
     * (`D-DIS-024`). Null means the server runs from a checkout elsewhere,
     * which the container cannot see either, so only the absolute entrypoint
     * exists for it.
     */
    private function installedEntrypoint(): ?string
    {
        $directories = [Typo3Cli::binDirectory($this->project), 'vendor/bin'];
        foreach (array_unique(array_filter($directories)) as $directory) {
            if (is_file($this->project . '/' . $directory . '/' . self::SERVER)) {
                return $directory . '/' . self::SERVER;
            }
        }

        if (str_starts_with($this->entrypoint, $this->project . '/')) {
            return substr($this->entrypoint, strlen($this->project) + 1);
        }

        return null;
    }

    private function installTomlConfiguration(string $relativePath, string $key): string
    {
        $path = $this->project . '/' . $relativePath;
        $configuration = is_file($path) ? (string) file_get_contents($path) : '';
        $section = $this->tomlSection($configuration, $key);
        if ($section !== null) {
            $header = substr_count(substr($configuration, 0, (int) strpos($configuration, $section)), "\n") + 1;
            $configuration = str_replace(
                $section,
                $this->rewrittenTomlSection($section, $key, $relativePath, $header),
                $configuration,
            );
        } else {
            $separator = $configuration === '' || str_ends_with($configuration, "\n\n")
                ? ''
                : (str_ends_with($configuration, "\n") ? "\n" : "\n\n");
            $configuration .= $separator . $this->expectedTomlSection($key);
        }

        return $this->message($this->write($path, $configuration), $path);
    }

    /**
     * The section as it should read, with every line this package does not own
     * kept where the caller wrote it.
     *
     * The two lines this package writes are `command` and `args`. Everything else
     * in the section is the caller's, `env` above all. It is the only place a
     * TOML client can pass `TYPO3_DEV_COMPANION_EXCLUDE_TOOLS`, and the
     * `install` meant to keep the entry current deleted it (`D-AUD-006`).
     *
     * @param int $number which line of the file the section header is, so a
     *     refusal can name the line in the file rather than in the section
     */
    private function rewrittenTomlSection(string $section, string $key, string $relativePath, int $number): string
    {
        $lines = preg_split('/(?<=\n)/', $section) ?: [];
        $header = (string) array_shift($lines);

        $body = [];
        $words = [];
        foreach ($lines as $index => $line) {
            $name = $this->tomlKey($line, $relativePath, $key, $number + $index + 1);
            if ($name === 'command' || $name === 'args') {
                preg_match_all('/["\']([^"\']*)["\']/', $line, $quoted);
                $words = [...$words, ...$quoted[1]];
            }
            $body[$index] = ['name' => $name, 'text' => $line];
        }
        // An entry that starts something else is somebody's own, and which
        // command it starts is the only thing that says so. The caller's own
        // keys say nothing about whose server this is.
        if ($words !== [] && !$this->namesThisServer($words)) {
            throw new \RuntimeException(
                $relativePath . ' already has a different typo3-dev-companion server; refusing to replace it',
            );
        }

        // Each of the two goes back where the caller has it, so the section
        // keeps its order. One the section does not contain goes under the
        // header, which is where a section this writes from scratch has it.
        $ours = $this->ownTomlLines($key);
        $unwritten = $ours;
        $rewritten = '';
        foreach ($body as $line) {
            $name = $line['name'];
            if ($name !== null && isset($ours[$name])) {
                $rewritten .= $unwritten[$name] ?? '';
                unset($unwritten[$name]);

                continue;
            }
            $rewritten .= $line['text'];
        }

        return $header . implode('', $unwritten) . $rewritten;
    }

    /**
     * The key a line in a section assigns, null where it assigns none.
     *
     * A blank line and a comment have no key and stay as they are. Every other
     * line has to be a whole `key = value`. This path rewrites two lines of a
     * section and keeps the rest as copies. A value that continues on the next
     * line would come across without the key that opens it. A refusal is what
     * remains, because the alternative on record is a deletion.
     */
    private function tomlKey(string $line, string $relativePath, string $key, int $number): ?string
    {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            return null;
        }
        $matched = preg_match('/^([A-Za-z0-9_-]+|"[^"]*")\s*=\s*(\S.*)$/', $trimmed, $assignment) === 1;
        if (!$matched || !$this->isWholeTomlValue($assignment[2])) {
            throw new \RuntimeException(sprintf(
                '%s line %d, in [%s.%s], is not a key and a value on one line, so this cannot rewrite the '
                . 'section without dropping it; refusing. Put the value on one line, or take the section out '
                . 'and run this again',
                $relativePath,
                $number,
                $key,
                self::SERVER,
            ));
        }

        return trim($assignment[1], '"');
    }

    /** Whether a value ends on the line it started on: no open string, array or inline table. */
    private function isWholeTomlValue(string $value): bool
    {
        $bare = (string) preg_replace('/"(?:[^"\\\\]|\\\\.)*"|\'[^\']*\'/', '', $value);
        if (str_contains($bare, '"') || str_contains($bare, "'")) {
            return false;
        }
        $bare = (string) preg_replace('/#.*$/', '', $bare);

        return substr_count($bare, '[') === substr_count($bare, ']')
            && substr_count($bare, '{') === substr_count($bare, '}');
    }

    /**
     * The two lines this package writes, by the key each one assigns.
     *
     * @return array<string, string>
     */
    private function ownTomlLines(string $key): array
    {
        $lines = [];
        foreach (explode("\n", trim($this->expectedTomlSection($key), "\n")) as $line) {
            if (str_contains($line, '=')) {
                $lines[trim(strstr($line, '=', true) ?: '')] = $line . "\n";
            }
        }

        return $lines;
    }

    private function message(bool $written, string $path): string
    {
        return ($written ? 'Configured' : 'Reused') . ' typo3-dev-companion in ' . $path . '.';
    }

    private function expectedTomlSection(string $key): string
    {
        ['command' => $command, 'args' => $args] = $this->startedBy(null);

        return sprintf(
            "[%s.%s]\ncommand = %s\nargs = %s\n",
            $key,
            self::SERVER,
            json_encode($command, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            json_encode($args, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
        );
    }

    private function tomlSection(string $configuration, string $key): ?string
    {
        if (preg_match(
            '/^\[' . preg_quote($key, '/') . '\.typo3-dev-companion\]\R(?:(?!^\[).*(?:\R|$))*/m',
            $configuration,
            $matches,
        ) !== 1) {
            return null;
        }

        return $matches[0];
    }

    /** @param list<string> $previousSkills */
    private function publishSkills(string $skillsPath, array $previousSkills): string
    {
        $publish = self::skills();

        $messages = [];
        foreach ($publish as $skill) {
            $messages[] = $this->publishSkill($skillsPath, $skill);
        }
        foreach (array_diff($previousSkills, $publish) as $skill) {
            $this->removeDirectory($this->project . '/' . $skillsPath . '/' . $skill);
            $messages[] = 'Removed stale ' . $skill . ' from ' . $this->project . '/' . $skillsPath . '.';
        }

        return implode("\n", $messages);
    }

    private function publishSkill(string $skillsPath, string $skill): string
    {
        $source = Paths::root() . '/skills/' . $skill;
        $target = $this->project . '/' . $skillsPath . '/' . $skill;
        $this->removeDirectory($target);
        $this->copyDirectory($source, $target);
        // The order every skill starts in, written once and copied into each
        // of them. A copy rather than a shared file, because a published skill
        // lands in somebody else's project on its own. A reference that points
        // out of its own directory would resolve here and nowhere it is in use.
        $this->write(
            $target . '/' . self::BASE,
            (string) file_get_contents(Paths::root() . '/skills/' . basename(self::BASE)),
        );
        // The directory says to git what it is, rather than the project's own
        // `.gitignore` on its behalf. Everything in here comes from this
        // package and goes out whole again on the next run. The skills beside
        // it, the project's own, stand outside every word of it.
        $this->write($target . '/.gitignore', self::IGNORE_ALL);

        return 'Published ' . $skill . ' in ' . $target . '.';
    }

    /** @param array<string, mixed> $configuration */
    private function writeJson(string $path, array $configuration): bool
    {
        return $this->write($path, json_encode(
            $configuration,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
        ) . "\n");
    }

    /**
     * What the last run left here: the skills it published, and the clients it
     * published them for.
     *
     * A file from before the record listed clients has no `agents`, and so has
     * one from a project set up with the generic `.mcp.json` alone. Both are an
     * empty list rather than an error. Nothing is wrong there, there is just
     * nothing an `update` without an agent could act on.
     *
     * @return array{skills: list<string>, agents: list<string>, digest: string}
     */
    private static function readState(string $project): array
    {
        $path = $project . '/' . self::STATE;
        if (!is_file($path)) {
            return ['skills' => [], 'agents' => [], 'digest' => ''];
        }
        try {
            $state = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new \RuntimeException(self::STATE . ' is not valid JSON: ' . $exception->getMessage());
        }
        if (!is_array($state) || !is_array($state['skills'] ?? null)) {
            throw new \RuntimeException(self::STATE . ' must contain a skills array');
        }
        $skills = array_values(array_filter(
            $state['skills'],
            static fn(mixed $skill): bool => is_string($skill) && $skill !== '',
        ));
        $agents = array_values(array_filter(
            is_array($state['agents'] ?? null) ? $state['agents'] : [],
            static fn(mixed $agent): bool => is_string($agent)
                && (isset(self::AGENTS[$agent]) || $agent === self::GENERIC),
        ));
        // Absent in a state file from before the record listed anything but
        // names, and absent is not current there. What is in the project never
        // had a check, and `outdated()` says so rather than reads silence as a
        // match.
        $digest = is_string($state['digest'] ?? null) ? $state['digest'] : '';

        return ['skills' => $skills, 'agents' => $agents, 'digest' => $digest];
    }

    private function copyDirectory(string $source, string $target): void
    {
        if (!is_dir($source)) {
            throw new \RuntimeException('skill source does not exist: ' . $source);
        }
        if (!mkdir($target, 0777, true) && !is_dir($target)) {
            throw new \RuntimeException('could not create ' . $target);
        }
        foreach (Finder::create()->files()->in($source)->sortByName() as $file) {
            $contents = file_get_contents($file->getPathname());
            if ($contents === false) {
                throw new \RuntimeException('could not read ' . $file->getPathname());
            }
            $this->write($target . '/' . $file->getRelativePathname(), $contents);
        }
    }

    private function removeDirectory(string $path): void
    {
        if (is_link($path)) {
            if (!unlink($path)) {
                throw new \RuntimeException('could not remove ' . $path);
            }

            return;
        }
        if (!is_dir($path)) {
            return;
        }
        // The finder walks a directory before what is in it, so in reverse it
        // returns the deepest entry first. That is the order for a removal
        // of the entries. A symlink to a directory goes as a link rather than
        // as a descent, the way the walk itself leaves it alone.
        $entries = Finder::create()->in($path)->ignoreDotFiles(false)->ignoreVCS(false)->reverseSorting();
        foreach ($entries as $entry) {
            $removed = $entry->isDir() && !$entry->isLink()
                ? rmdir($entry->getPathname())
                : unlink($entry->getPathname());
            if (!$removed) {
                throw new \RuntimeException('could not remove ' . $entry->getPathname());
            }
        }
        if (!rmdir($path)) {
            throw new \RuntimeException('could not remove ' . $path);
        }
    }

    /**
     * Whether the file changed; a file that already says this stays as it is.
     */
    private function write(string $path, string $contents): bool
    {
        $directory = dirname($path);
        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new \RuntimeException('could not create ' . $directory);
        }
        if (is_file($path) && file_get_contents($path) === $contents) {
            return false;
        }
        if (file_put_contents($path, $contents) === false) {
            throw new \RuntimeException('could not write ' . $path);
        }

        return true;
    }
}
