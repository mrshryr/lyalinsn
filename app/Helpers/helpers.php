<?php

if (! function_exists('images')) {
    /**
     * Generate the URL for an image.
     *
     * @param string $path
     * @return string
     */
    function images($path)
    {
        return asset('storage/' . $path); // Adjust as needed
    }
}
