<?php

declare(strict_types=1);

/**
 * Shared bootstrap for every example's run.php.
 *
 * Loads the Composer autoloader (which pulls in the `foundation/inky`
 * package) and provides inky_example(), a tiny helper that gives each
 * example a clean output directory under dist/.
 *
 * Runtime note (see SUITE.md "Runtime requirements"): the published
 * package includes the Inky engine. The auto-detected FfiDriver finds it
 * inside vendor/foundation/inky, so no driver is constructed here.
 *
 * The same is true for a local Inky checkout (see README, "Run against a
 * local Inky checkout"). Composer then installs foundation/inky as a
 * symlink to ../inky/bindings/php. PHP resolves __DIR__ through that
 * symlink, so FfiDriver finds libinky in ../inky/target/release. To use
 * another library file, set the INKY_LIB_PATH environment variable.
 */

require __DIR__ . '/vendor/autoload.php';

/**
 * Return the dist output directory for an example, creating it if needed.
 *
 * Every run.php starts with:
 *   require __DIR__ . '/../../bootstrap.php';
 *   $dist = inky_example('01-quickstart');
 */
function inky_example(string $name): string
{
    $dir = __DIR__ . '/dist/' . $name;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return $dir;
}
