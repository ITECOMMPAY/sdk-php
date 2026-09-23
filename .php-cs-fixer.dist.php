<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())->in(__DIR__);

return (new PhpCsFixer\Config())
    ->setRules([
        '@PER-CS' => true,
        'cast_spaces' => false,
        'trailing_comma_in_multiline' => false,
    ])
    ->setFinder($finder);