<?php

if (!function_exists('ml')) {
    function ml($json, $fallback = 'en') {
        $locale = app()->getLocale();
        $arr = is_array($json) ? $json : (json_decode($json, true) ?: []);
        return $arr[$locale] ?? $arr[$fallback] ?? '';
    }
}