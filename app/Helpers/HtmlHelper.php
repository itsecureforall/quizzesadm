<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

function getImageFile($file)
{
    if($file != ''){
        return asset($file);
    }
    else{
        return asset('assets/images/no-image.png');
    }
}

if (! function_exists('getColorInArray')) {

    function getColorInArray($value) {

        $sections = ['sky', 'lime', 'sunshine', 'azure', 'copper', 'ruby', 'amber', 'turquoise', 'saffron', 'cobalt', 'magenta', 'charcoal', 'primary', 'success', 'warning', 'info', 'dark', 'rose'];
        $default = 'primary';
        if (Arr::has($sections, $value)) {
            return $sections[$value];
        }
        return $default;
    }
}

if (! function_exists('convertTimeToSeconds')) {

    function convertTimeToSeconds($value) {
        list($hours, $minutes, $seconds) = sscanf($value, '%d:%d:%d');
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }
}

if (! function_exists('convertSecondsToTime')) {

    function convertSecondsToTime($value) {
        $hours = floor($value / 3600);
        $minutes = floor($value % 3600/60);
        $seconds = $value % 60;
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }
}

if (! function_exists('convertTimeMinutes')) {

    function convertTimeMinutes($value) {
        list($hours, $minutes, $seconds) = explode(':', $value);
        return $hours * 60 + $minutes + $seconds / 60;
    }
}

/**
 * Convertit une chaîne de temps au format HH:MM:SS en minutes.
 *
 * @param string $time
 * @return int
 */
if (! function_exists('convertTimeToMinutes')) {
    function convertTimeToMinutes($time)
    {
        list($hours, $minutes, $seconds) = explode(':', $time);
        return ($hours * 60) + $minutes + ($seconds > 0 ? 1 : 0); // Ajoute 1 minute si les secondes sont présentes
    }
}

if (! function_exists('activeClass')) {
    /**
     * Get the active class if the condition is not falsy.
     *
     * @param        $condition
     * @param string $activeClass
     * @param string $inactiveClass
     *
     * @return string
     */
    function activeClass($condition, $activeClass = 'current-menu-item', $inactiveClass = '')
    {
        //return $condition ? $activeClass : $inactiveClass;
    }
}

if (! function_exists('set_active')) {
    /**
     * @param string $route
     */
    function set_active(string $route): string
    {
        //dd(Route::currentRouteName());
        return Route::currentRouteName() == $route ? 'current-menu-item' : '';
    }
}

if (! function_exists('setActiveMenuItem')) {
    /**
     * @param string $route
     */
    function setActiveMenuItem(string $route): string
    {
        return Route::currentRouteName() == $route ? true : false;
    }
}


if (! function_exists('setOpenMenuItem')) {
    /**
     * @param string $route
     */
    function setOpenMenuItem(string $prefix): string
    {
        //dd(Request::is('/keepitsafe/courses*'), Route::current(), $prefix);
        return  Request::is('keepitsafe/'.$prefix.'*') ? true : false;
    }
}


// Determine if specified path is active path
if (!function_exists('classActivePath')) {
    function classActivePath($path)
    {
        $parts = explode('/', Request::path());
        if ($parts[0] == $path || Request::is($path)) {
            return 'current-menu-item';
        }

        return '';
    }
}

if (! function_exists('htmlLang')) {
    /**
     * Access the htmlLang helper.
     */
    function htmlLang()
    {
        return str_replace('_', '-', app()->getLocale());
    }
}
