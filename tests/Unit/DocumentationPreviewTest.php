<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Output\BufferedOutput;
use TYPO3\DevCompanion\Process\CommandRunner;
use TYPO3\DevCompanion\Tests\Support\Decision;
use TYPO3\DevCompanion\Tests\Support\Directory;
use TYPO3\DevCompanion\Upkeep\Command\DocumentationPreview;

/**
 * What `bin/cli documentation:preview` is for is the order, so the order is what
 * this test checks.
 *
 * Each step is correct on its own and none of the orders is free. The renderer
 * publishes the copy rather than the sources, so a render before the copy write
 * renders the previous one. The theme's finish step reads the pages the
 * renderer has just written.
 *
 * Nothing here fetches a renderer or starts one. The constructor takes the
 * runner (`R-COD-003`), and the cases assert on the sequence of calls the stub
 * got.
 */
final class DocumentationPreviewTest extends TestCase
{
    /** Where the build lands, which is never the `.site` of this checkout. */
    private string $into = '';

    /** @var list<string> every command the stub was asked for, in order */
    private array $ran = [];

    /** Which command the stub answers with a failure, or none. */
    private ?string $fails = null;

    /** What the stub got the order to leave on, and whether a stop followed. */
    private string $served = '';
    private bool $stopped = false;

    /** What the stub says a server died with, or null for one that stays up. */
    private ?string $refuses = null;

    protected function setUp(): void
    {
        $this->into = sys_get_temp_dir() . '/dev-companion-preview-' . getmypid();
        $this->ran = [];
        $this->fails = null;
        $this->served = '';
        $this->stopped = false;
        $this->refuses = null;
    }

    protected function tearDown(): void
    {
        Directory::remove($this->into);
    }

    /**
     * @param list<?list<string>> $looks what each look of a watch says, in order; the last one ends it
     */
    private function preview(array $looks = []): DocumentationPreview
    {
        $runner = self::createStub(CommandRunner::class);
        $runner->method('run')->willReturnCallback(function (array $command): array {
            $this->ran[] = implode(' ', $command);
            $ok = $this->fails === null || !str_contains(implode(' ', $command), $this->fails);

            return ['ok' => $ok, 'exitCode' => $ok ? 0 : 1, 'output' => '', 'error' => $ok ? '' : 'what went wrong'];
        });

        $runner->method('start')->willReturnCallback(function (array $command): \Closure|string {
            $this->served = implode(' ', $command);

            return $this->refuses ?? function (): void {
                $this->stopped = true;
            };
        });

        return new DocumentationPreview($runner, static function () use (&$looks): ?array {
            return array_shift($looks);
        });
    }

    private function renders(): int
    {
        return count(array_filter($this->ran, static fn(string $ran): bool => str_contains($ran, 'vendor/bin/guides')));
    }

    /** The whole of it in one call, and each step over what the one before it wrote. */
    #[Decision('D-DOC-028')]
    #[Test]
    public function onePreviewFetchesTheRendererThenRendersThenFinishes(): void
    {
        $output = new BufferedOutput();

        self::assertSame(0, ($this->preview())($output, $this->into));

        self::assertStringContainsString('composer require', implode("\n", $this->ran));
        $render = array_search(true, array_map(
            static fn(string $ran): bool => str_contains($ran, 'vendor/bin/guides'),
            $this->ran,
        ), true);
        $finish = array_search(true, array_map(
            static fn(string $ran): bool => str_contains($ran, 'soul-finish.js'),
            $this->ran,
        ), true);
        self::assertIsInt($render);
        self::assertIsInt($finish);
        self::assertGreaterThan($render, $finish, 'the finish step read pages the renderer had not written');
        // This process writes the copy rather than a command, so what says it
        // ran first is the file the renderer got — `D-DOC-028`.
        self::assertFileExists($this->into . '/source/index.rst');
        self::assertStringContainsString('read it: php -S', $output->fetch());
    }

    /**
     * A preview takes the newest theme once, as the published render does. A
     * watch renders again after every paragraph and fetches nothing then —
     * `D-DOC-028`.
     */
    #[Decision('D-DOC-028')]
    #[Test]
    public function aRendererThatIsAlreadyThereTakesTheNewestThemeOnce(): void
    {
        $binary = $this->into . '/renderer/vendor/bin';
        mkdir($binary, 0777, true);
        touch($binary . '/guides');

        ($this->preview())(new BufferedOutput(), $this->into);

        $composer = array_values(array_filter($this->ran, static fn(string $ran): bool => str_contains($ran, 'composer')));
        self::assertCount(1, $composer);
        self::assertStringContainsString('composer require', $composer[0]);
        self::assertStringContainsString('typo3/soul-guides-theme:*', $composer[0]);
    }

    /**
     * A step that failed stops the rest, and the report quotes what it said —
     * `D-DOC-028`.
 */
    #[Decision('D-DOC-028')]
    #[Test]
    public function aFailedStepStopsThePreviewAndQuotesTheCommand(): void
    {
        $this->fails = 'vendor/bin/guides';
        $output = new BufferedOutput();

        self::assertSame(1, ($this->preview())($output, $this->into));
        self::assertStringContainsString('what went wrong', $output->fetch());
        self::assertStringNotContainsString('soul-finish.js', implode("\n", array_slice($this->ran, -1)));
    }

    /** A look that saw nothing renders nothing, and one that saw a save renders once and says which. */
    #[Test]
    public function aWatchRendersAgainAfterASaveAndNamesTheFile(): void
    {
        $output = new BufferedOutput();
        mkdir($this->into . '/renderer/vendor/bin', 0777, true);
        touch($this->into . '/renderer/vendor/bin/guides');

        self::assertSame(0, ($this->preview([[], ['documentation/readme.rst'], [], null]))($output, $this->into, true));

        self::assertSame(2, $this->renders());
        // The render after a save fetches nothing — `D-DOC-028`.
        self::assertCount(1, array_filter($this->ran, static fn(string $ran): bool => str_contains($ran, 'composer require')));
        self::assertStringContainsString("Ctrl-C stops both\n", $printed = $output->fetch());
        self::assertMatchesRegularExpression('/^\d\d:\d\d:\d\d documentation\/readme\.rst$/m', $printed);
    }

    /**
     * The watch serves what it renders, on the port the caller gave it, and
     * takes the server down with it.
     */
    #[Test]
    public function aWatchServesTheSiteAndStopsTheServerWithIt(): void
    {
        $output = new BufferedOutput();

        self::assertSame(0, ($this->preview([null]))($output, $this->into, true, 8123));

        self::assertStringContainsString('-S localhost:8123 -t ' . $this->into . '/html', $this->served);
        self::assertTrue($this->stopped, 'the server outlived the watch');
        self::assertStringContainsString('http://localhost:8123/', $output->fetch());
    }

    /**
     * A port in use ends the watch with what the server said, rather than a
     * watch for nobody.
     */
    #[Test]
    public function aPortThatIsTakenEndsTheWatchWithTheReason(): void
    {
        $this->refuses = 'Failed to listen on localhost:8000 (reason: Address already in use)';
        $output = new BufferedOutput();

        self::assertSame(1, ($this->preview([null]))($output, $this->into, true));

        self::assertStringContainsString('Address already in use', $output->fetch());
        self::assertSame(1, $this->renders(), 'the watch went on without a server');
    }

    /** The save that finishes a half-typed directive is what a watch is for, so the failure before it ends nothing. */
    #[Test]
    public function aRenderThatFailedDoesNotEndTheWatch(): void
    {
        $this->fails = 'vendor/bin/guides';

        ($this->preview([['documentation/readme.rst'], null]))(new BufferedOutput(), $this->into, true);

        self::assertSame(2, $this->renders());
    }
}
