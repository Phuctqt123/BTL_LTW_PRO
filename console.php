<?php

require_once __DIR__ . '/app/Core/bootstrap.php';

$command = $argv[1] ?? '';

if ($command !== 'migrate') {
    echo "Usage: php console.php migrate\n";
    exit($command ? 1 : 0);
}

$schema = BASE_PATH . '/database/migrations/schema.sql';
if (!is_file($schema)) {
    fwrite(STDERR, "Schema file not found: {$schema}\n");
    exit(1);
}

$mysql = sprintf(
    'mysql -h%s -u%s %s < %s',
    escapeshellarg(DB_HOST),
    escapeshellarg(DB_USER),
    DB_PASS === '' ? '' : '-p' . escapeshellarg(DB_PASS),
    escapeshellarg($schema)
);

passthru($mysql, $exitCode);
exit((int) $exitCode);
