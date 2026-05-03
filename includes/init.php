<?php
declare(strict_types=1);

/**
 * Web path to project root (e.g. '' or '/phoolkunjHimanshi').
 * Works from index.php and from collections/*.php.
 */
function base_url(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $script = '/' . ltrim(str_replace('\\', '/', $script), '/');
    $segments = array_values(array_filter(explode('/', $script), static fn(string $s): bool => $s !== ''));
    array_pop($segments);
    if ($segments !== [] && end($segments) === 'collections') {
        array_pop($segments);
    }

    $cached = $segments === [] ? '' : '/' . implode('/', $segments);
    return $cached;
}

/** Absolute-style URL path to an asset under /assets/ */
function asset_url(string $path): string
{
    $path = str_replace('\\', '/', ltrim($path, '/'));
    $base = base_url();
    return ($base === '' ? '' : $base) . '/assets/' . $path;
}

/** Absolute-style URL path to another PHP page from site root */
function page_url(string $path): string
{
    $path = str_replace('\\', '/', ltrim($path, '/'));
    $base = base_url();
    if ($base === '') {
        return '/' . $path;
    }
    return $base . '/' . $path;
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
