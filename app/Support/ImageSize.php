<?php

namespace App\Support;

/**
 * width="…" height="…" attributes for an <img>, so the browser reserves space before it loads.
 * Works for raster images (via getimagesize) and SVGs (read from width/height or viewBox).
 */
class ImageSize
{
    public static function attr(string $path): string
    {
        if (! is_file($path)) {
            return '';
        }

        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'svg') {
            $size = @getimagesize($path);

            return $size ? $size[3] : '';
        }

        $head = (string) file_get_contents($path, false, null, 0, 4096);

        if (preg_match('/viewBox\s*=\s*"[\d.\-]+[\s,]+[\d.\-]+[\s,]+([\d.]+)[\s,]+([\d.]+)"/i', $head, $m)) {
            [$w, $h] = [$m[1], $m[2]];
        } elseif (preg_match('/\swidth\s*=\s*"([\d.]+)(px)?"/i', $head, $wm) && preg_match('/\sheight\s*=\s*"([\d.]+)(px)?"/i', $head, $hm)) {
            [$w, $h] = [$wm[1], $hm[1]];
        } else {
            return '';
        }

        return sprintf('width="%d" height="%d"', round((float) $w), round((float) $h));
    }
}
