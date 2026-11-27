<?php
// Full-page cache for the public landing pages (city, route and blog pages).
// The first visit renders the page with PHP and saves the finished HTML to
// /pc/<key>.html; .htaccess then serves that file directly, without starting
// PHP at all, so a traffic spike cannot exhaust the host's PHP workers.
// deploy.py empties /pc after every upload, so a changed page is rebuilt on
// its next visit. Only plain GET requests with no query string are cached,
// and only when the page finished with status 200.

function mmv_page_cache_start($key) {
    // The visitor's own URL must have no query string (the internal rewrite adds ?slug=, so
    // QUERY_STRING is never empty here: look at REQUEST_URI instead).
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || strpos($_SERVER['REQUEST_URI'] ?? '?', '?') !== false) return;
    if (!preg_match('/^[a-z0-9-]{1,120}$/', $key)) return;
    $dir = dirname(__DIR__) . '/pc';
    ob_start();
    register_shutdown_function(function () use ($dir, $key) {
        $html = ob_get_contents();
        if (ob_get_level() > 0) ob_end_flush();
        if (http_response_code() !== 200 || !is_string($html) || strlen($html) < 2000 || strpos($html, '</html>') === false) return;
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) return;
        $tmp = $dir . '/.' . $key . '.' . bin2hex(random_bytes(4));
        if (@file_put_contents($tmp, $html) !== false) {
            @rename($tmp, $dir . '/' . $key . '.html');
        } else {
            @unlink($tmp);
        }
    });
}
