<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

// PHP 8.3 is the newest syntax phpBB's validator (EPV) can parse, even though the extension requires PHP 8.4.
return RectorConfig::configure()
    ->withPaths([__DIR__ . '/domain', __DIR__ . '/application', __DIR__ . '/infrastructure', __DIR__ . '/tests/unit'])
    ->withCache(__DIR__ . '/.cache/rector')
    ->withPhpSets(php83: true)
    ->withPreparedSets(deadCode: true, codeQuality: true, typeDeclarations: true)
    ->withIndent("\t");
