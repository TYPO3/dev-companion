<?php

declare(strict_types=1);

/*
 * Packs a staged copy of the server into one phar. `BinaryBuild` runs it in a
 * subprocess of its own, because `phar.readonly` is a system setting that only
 * a command line flag can turn off. It is never included.
 *
 * Usage: php -d phar.readonly=0 pack-phar.php <staged directory> <phar path>
 */

[, $stage, $target] = ($_SERVER['argv'] ?? []) + [null, null, null];
if (!is_string($stage) || !is_string($target) || !is_dir($stage)) {
    fwrite(STDERR, "usage: pack-phar.php <staged directory> <phar path>\n");
    exit(2);
}

@unlink($target);
$phar = new Phar($target, 0, 'typo3-dev-companion.phar');
$phar->buildFromDirectory($stage);

// The entrypoint starts with a shebang, which a stub that requires it would
// print as output on the protocol's stream.
$phar->setStub(<<<'STUB'
    <?php
    Phar::mapPhar('typo3-dev-companion.phar');
    require 'phar://typo3-dev-companion.phar/bin/typo3-dev-companion';
    __HALT_COMPILER();
    STUB . "\n");
