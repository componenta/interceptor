<?php

declare(strict_types=1);

$package = dirname(__DIR__);
$local = $package . '/vendor/autoload.php';
if (is_file($local)) {
    require $local;
    return;
}

// test-packages.php installs dependencies once for the sibling checkouts.
// FirstCapture.php starts a fresh PHP process and needs the same fixtures.
/** @var \Composer\Autoload\ClassLoader $loader */
$loader = require dirname($package) . '/interceptor-app/integration/vendor/autoload.php';
$loader->addPsr4('Componenta\\Interceptor\\', $package . '/src', true);
$loader->addPsr4('Componenta\\Interceptor\\Tests\\', __DIR__, true);
