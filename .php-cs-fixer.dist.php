<?php

$header = <<<EOF
AJGL CSV RFC Component

Copyright (C) Antonio J. García Lagar <aj@garcialagar.es>

For the full copyright and license information, please view the LICENSE
file that was distributed with this source code.
EOF;

return (new \PhpCsFixer\Config())
    ->setRules(
        [
            '@auto' => true,
            '@autoPHPMigration' => true,
            'header_comment' => ['header' => $header],
        ]
    )
    ->setFinder(
        (new \PhpCsFixer\Finder())
            ->in(__DIR__.'/src')
            ->in(__DIR__.'/tests')
    )
;
