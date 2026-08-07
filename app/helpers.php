<?php

if (!function_exists('image_url')) {
    function image_url($path)
    {
        if (empty($path)) {
            return asset('images/placeholder.png');
        }

        // Agar already full URL hai (Cloudinary), waisa hi return karo
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Warna purani local storage path samjho
        return asset('storage/' . $path);
    }
}