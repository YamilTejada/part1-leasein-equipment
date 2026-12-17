<?php

namespace App\Modules\Equipment\Domain;

final class EquipmentCode
{
    public const MAX_LENGTH = 100;

    /** Fold case for a literal substring search while preserving punctuation. */
    public static function normalize(string $code): string
    {
        return mb_strtolower($code, 'UTF-8');
    }
}
