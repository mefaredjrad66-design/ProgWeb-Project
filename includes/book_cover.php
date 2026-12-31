<?php

function getBookCoverUrl($filename, $prefix = '')
{
    $filename = basename(trim((string) $filename));

    if ($filename === '') {
        return '';
    }

    $filePath = __DIR__ . '/../assets/uploads/' . $filename;

    if (!is_file($filePath)) {
        return '';
    }

    return $prefix . 'assets/uploads/' . rawurlencode($filename);
}
