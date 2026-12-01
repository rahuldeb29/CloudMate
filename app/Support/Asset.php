<?php

namespace App\Support;

/**
 * Address of a stylesheet or script with the time it last changed, e.g. /assets/css/home.css?v=1796027408.
 * A changed file gets a new address, so browsers never pair an old copy with a newer page.
 */
class Asset
{
    public static function url(string $path): string
    {
        $file = public_path($path);

        return asset($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}
