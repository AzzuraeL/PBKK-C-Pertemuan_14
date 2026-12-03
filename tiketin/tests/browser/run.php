<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$publicDir = $projectRoot . DIRECTORY_SEPARATOR . 'public';
$smokeScript = __DIR__ . DIRECTORY_SEPARATOR . 'smoke.cjs';
$captureFlag = in_array('--capture', $argv, true) ? ' --capture' : '';

$port = 8090;
$host = "127.0.0.1:{$port}";
$nullDevice = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';

$descriptors = [
    0 => ['pipe', 'r'],
    1 => ['file', $nullDevice, 'w'],
    2 => ['file', $nullDevice, 'w'],
];

$serverCmd = sprintf('php -S %s -t %s', $host, escapeshellarg($publicDir));
$proc = proc_open($serverCmd, $descriptors, $pipes, $projectRoot);

if (! is_resource($proc)) {
    fwrite(STDERR, "Failed to start temporary PHP server.\n");
    exit(1);
}

usleep(800000);

$exitCode = 1;
try {
    $nodeCmd = sprintf('node %s %s%s', escapeshellarg($smokeScript), escapeshellarg("http://{$host}"), $captureFlag);
    passthru($nodeCmd, $exitCode);
} finally {
    if (isset($pipes[0]) && is_resource($pipes[0])) {
        fclose($pipes[0]);
    }
    proc_terminate($proc);
    proc_close($proc);
}

exit($exitCode);
