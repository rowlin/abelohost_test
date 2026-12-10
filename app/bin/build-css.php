<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

use ScssPhp\ScssPhp\Compiler;
use ScssPhp\ScssPhp\OutputStyle;

require __DIR__ . '/../vendor/autoload.php';

$source = __DIR__ . '/../assets/scss/style.scss';
$target = __DIR__ . '/../assets/css/style.css';

$compiler = new Compiler();
$compiler->setOutputStyle(OutputStyle::EXPANDED);

try {
    $css = $compiler->compileFile($source)->getCss();
} catch (Throwable $e) {
    fwrite(STDERR, "SCSS compilation failed: {$e->getMessage()}\n");
    exit(1);
}

$banner = "/* Generated from assets/scss/style.scss. Run: make assets */\n";
file_put_contents($target, $banner . $css);

fwrite(STDOUT, "Compiled {$source} -> {$target}\n");
