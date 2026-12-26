<?php
// Run with php tests/render.php. Each request needs its own Kirby instance.
if (PHP_SAPI !== 'cli') exit;
chdir(dirname(__DIR__));

if (!isset($argv[1])) {
    if (!is_readable('content/site.txt')) {
        throw new RuntimeException('Kirby needs read access to content/site.txt');
    }
    $routes = [
        '/', '/about', '/map', '/journey', '/journey/asia-oceania',
        '/projects', '/projects/project-a', '/gallery', '/posts',
        '/posts?continents=europe&countries=dk',
        '/gallery?continents=oceania&countries=au', '/missing-page', '/panel/login',
    ];
    foreach (glob('content/*-posts/*/*/*/post.txt') as $file) {
        $routes[] = preg_replace('~/[0-9]+-~', '/', substr(dirname(str_replace('\\', '/', $file)), 7));
    }
    $failed = 0;
    foreach ($routes as $route) {
        $process = proc_open([PHP_BINARY, __FILE__, $route], [STDIN, STDOUT, STDERR], $pipes);
        if (proc_close($process) !== 0) {
            fwrite(STDERR, "Failed: $route\n");
            $failed++;
        }
    }
    printf("PHP %s: %d routes, %d failures\n", PHP_VERSION, count($routes), $failed);
    exit($failed ? 1 : 0);
}

$route = $argv[1];
$panelLogin = $route === '/panel/login';
$script = $panelLogin ? '/panel/index.php' : '/index.php';
session_save_path(sys_get_temp_dir());
$_SERVER = array_merge($_SERVER, [
    'HTTP_HOST' => 'localhost', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => 80,
    'SERVER_ADDR' => '127.0.0.1', 'REMOTE_ADDR' => '127.0.0.1',
    'REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $route, 'SERVER_PROTOCOL' => 'HTTP/1.1',
    'SCRIPT_NAME' => $script, 'PHP_SELF' => $script,
    'SCRIPT_FILENAME' => getcwd() . $script, 'DOCUMENT_ROOT' => getcwd(),
]);
parse_str(parse_url($route, PHP_URL_QUERY) ?? '', $_GET);

// Kirby turns off error reporting in production. Capture diagnostics anyway.
$diagnostics = [];
set_error_handler(function ($level, $message, $file, $line) use (&$diagnostics) {
    $diagnostics["$file:$line $message"] = true;
    return true;
});
ob_start();
register_shutdown_function(function () use ($route, $panelLogin, &$diagnostics) {
    $html = ob_get_clean();
    $status = http_response_code() ?: 200;
    $expected = $route === '/missing-page' ? 404 : 200;
    $marker = match (true) {
        $panelLogin => 'type="password"',
        str_starts_with($route, '/gallery?') => 'data-pswp-width',
        str_starts_with($route, '/posts/') => 'blog-entry',
        default => 'Beyond Horizon',
    };
    if ($diagnostics || $status !== $expected || !str_contains($html, $marker)
        || !str_contains(strtolower($html), '</html>')) {
        fwrite(STDERR, "HTTP $status, expected complete page with $marker\n");
        foreach ($diagnostics as $message => $_) fwrite(STDERR, "$message\n");
        exit(1);
    }
});
require getcwd() . $script;
