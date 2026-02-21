<?php

use Symfony\Component\VarDumper\VarDumper;

if (!function_exists('dump')) {
    function dump(mixed ...$vars): void
    {
        foreach ($vars as $var) {
            VarDumper::dump($var);
        }
    }
}

if (!function_exists('dd')) {
    function dd(mixed ...$vars): never
    {
        dump(...$vars);
        exit(1);
    }
}

if (!function_exists('d')) {
    function d(mixed ...$vars): void
    {
        dump(...$vars);
    }
}

if (!function_exists('ddd')) {
    function ddd(mixed ...$vars): never
    {
        dd(...$vars);
    }
}
