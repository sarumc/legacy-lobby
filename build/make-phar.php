<?php

declare(strict_types=1);

if ($argc < 3) {
	fwrite(STDERR, "Usage: php make-phar.php <phar_name> <git_hash>\n");
	exit(1);
}

$pharName = $argv[1];
$gitHash  = $argv[2];

define('PHAR_FILE', __DIR__ . '/../' . $pharName . '.phar');
const PLUGIN_FILE   = __DIR__ . '/../plugin.yml';
const SRC_DIR       = __DIR__ . '/../src';
const RESOURCES_DIR = __DIR__ . '/../resources';
const COMPOSER_FILE = __DIR__ . '/../composer.json';

function createPhar(string $gitHash, string $pharName) : void {
	if (file_exists(PHAR_FILE)) {
		unlink(PHAR_FILE);
	}

	try {
		$phar = new Phar(PHAR_FILE);
		$phar->startBuffering();

		$phar->setStub($phar->createDefaultStub('src/saru/' . strtolower($pharName) . '/' . ucfirst($pharName) . '.php'));

		addFilesToPhar($phar, SRC_DIR, 'src/');
		if (is_dir(RESOURCES_DIR)) {
			addFilesToPhar($phar, RESOURCES_DIR, 'resources/');
		}
		addFileToPhar($phar, PLUGIN_FILE, 'plugin.yml');
		addFileToPhar($phar, COMPOSER_FILE, 'composer.json');

		$phar->setMetadata([
			'git_hash'   => $gitHash,
			'build_date' => date('Y-m-d H:i:s'),
		]);

		$phar->stopBuffering();
		echo "Created " . PHAR_FILE . "\n";
	} catch (Exception $e) {
		fwrite(STDERR, "Failed: " . $e->getMessage() . "\n");
		exit(1);
	}
}

function addFilesToPhar(Phar $phar, string $directory, string $prefix = '') : void {
	if (!is_dir($directory)) return;

	$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
	foreach ($it as $file) {
		if ($file->isFile()) {
			$phar->addFile($file->getPathname(), $prefix . str_replace($directory . '/', '', $file->getPathname()));
		}
	}
}

function addFileToPhar(Phar $phar, string $filePath, string $pharPath) : void {
	if (file_exists($filePath)) {
		$phar->addFile($filePath, $pharPath);
	}
}

createPhar($gitHash, $pharName);
