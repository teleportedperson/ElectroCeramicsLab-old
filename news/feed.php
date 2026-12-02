<?php
$html = file_get_contents(__DIR__ . '/news.html');
$html = preg_replace_callback(
    '/\bsrc=(["\'])(\.\.\/img\/[^"\']+)\1/i',
    function ($matches) {
        $src = $matches[2];
        if (strpos($src, '?v=') !== false) {
            return $matches[0];
        }
        $file = dirname(__DIR__) . '/' . substr($src, 3);
        $version = is_file($file) ? filemtime($file) : 1;
        return 'src=' . $matches[1] . $src . '?v=' . $version . $matches[1];
    },
    $html
);
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
echo $html;
