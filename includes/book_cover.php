<?php

function getBookCoverUrl($filename, $prefix = '')
{
    $filename = basename(trim((string) $filename));

    if ($filename !== '') {
        $filePath = __DIR__ . '/../assets/uploads/' . $filename;

        if (is_file($filePath)) {
            return $prefix . 'assets/uploads/' . rawurlencode($filename);
        }
    }

    return $prefix . 'assets/images/book-placeholder.svg';
}