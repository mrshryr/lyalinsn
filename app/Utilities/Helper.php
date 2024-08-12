<?php

namespace App\Utilities;

class Helper
{
    /**
     * Create a new class instance.
     */
    public static function formatName($firstName, $lastName)
    {
        return ucfirst($firstName) . ' ' . ucfirst($lastName);
    }
}
