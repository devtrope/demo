<?php

if (false === function_exists('env')) {
    function env(string $key, string|int $default): string|int
    {
        if (false === getenv($key)) {
            return $default;
        }
        return (string) getenv($key);
    }
}
