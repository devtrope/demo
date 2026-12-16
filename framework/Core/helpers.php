<?php

if (false === function_exists('env')) {
    function env(string $key, string $default): string
    {
        if (false === getenv($key)) {
            return $default;
        }
        return (string) getenv($key);
    }
}
