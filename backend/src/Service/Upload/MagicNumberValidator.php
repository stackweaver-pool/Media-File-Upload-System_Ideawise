<?php

namespace App\Service\Upload;

class MagicNumberValidator
{
    private const SIG = [
        'image/jpeg' => ["\xFF\xD8\xFF"],
        'image/png' => ["\x89PNG"],
        'video/mp4' => ["ftyp"],
    ];

    public function validate(string $bin, string $expected): bool
    {
        if (!isset(self::SIG[$expected])) return false;

        $prefix = substr($bin, 0, 16);

        foreach (self::SIG[$expected] as $sig) {
            if (str_contains($prefix, $sig)) return true;
        }

        return false;
    }
}
