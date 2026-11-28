<?php
declare(strict_types=1);
/*
 * This file is part of the CitOmni framework.
 * Low overhead, high performance, ready for anything.
 *
 * For more information, visit https://github.com/citomni
 *
 * Copyright (c) 2012-present Lars Grove Mortensen
 * SPDX-License-Identifier: MIT
 *
 * For full copyright, trademark, and license information,
 * please see the LICENSE file distributed with this source code.
 */

/*
 * Class loading for the suites and for the apps they serve. Not a suite of its own;
 * tests/run.php only collects run.php and database.php.
 *
 * tests/bootstrap.php requires this file, and so does the public/index.php of every app
 * that a suite writes. Those apps run in PHP's built-in web server, which inherits
 * CITOMNI_TEST_VENDOR from the suite.
 *
 * Provides:
 * - Composer's autoloader from the directory in CITOMNI_TEST_VENDOR, an app's vendor/:
 *   mcp/sdk and the other packages load only through it. When the variable is unset or the
 *   directory has no autoload.php, nothing is loaded, and the suites skip through
 *   skipWithout().
 * - This package's src/ and tests/ in front of Composer's autoloader, so the classes under
 *   test are those of this checkout and not those of the app's copy of the package, and the
 *   test classes load although an app's autoloader leaves out the autoload-dev of its
 *   packages.
 */

$mcpTestVendor = (string)\getenv('CITOMNI_TEST_VENDOR');
if ($mcpTestVendor !== '' && \is_file($mcpTestVendor . '/autoload.php')) {
	require $mcpTestVendor . '/autoload.php';
}
unset($mcpTestVendor);

// Composer prepends its autoloader too; prepending this one after it puts this checkout first.
\spl_autoload_register(static function (string $class): void {
	// Longest prefix first: CitOmni\Mcp\Tests\ is also under CitOmni\Mcp\.
	static $roots = [
		'CitOmni\\Mcp\\Tests\\' => __DIR__ . '/',
		'CitOmni\\Mcp\\'        => __DIR__ . '/../src/',
	];

	foreach ($roots as $prefix => $dir) {
		if (\str_starts_with($class, $prefix)) {
			$file = $dir . \str_replace('\\', '/', \substr($class, \strlen($prefix))) . '.php';
			if (\is_file($file)) {
				require $file;
			}
			return;
		}
	}
}, true, true);
