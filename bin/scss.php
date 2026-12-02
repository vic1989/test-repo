<?php

declare(strict_types=1);

use ScssPhp\ScssPhp\Compiler;
use ScssPhp\ScssPhp\OutputStyle;

require __DIR__ . '/../vendor/autoload.php';

$compiler = new Compiler();
$compiler->setOutputStyle(OutputStyle::COMPRESSED);

$css = $compiler->compileFile(__DIR__ . '/../assets/scss/style.scss')->getCss();

$outputDir = __DIR__ . '/../public/assets/css';

if (!is_dir($outputDir)) {
    mkdir($outputDir, 0775, true);
}

file_put_contents($outputDir . '/style.css', $css);

echo 'Стили собраны' . PHP_EOL;
