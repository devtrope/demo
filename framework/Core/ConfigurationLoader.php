<?php

declare(strict_types=1);

namespace Ludens\Core;

use Exception;

final class ConfigurationLoader
{
    /**
     * @param string $path
     * @return Configuration
     */
    public function load(string $path): Configuration
    {
        $values = [];
        $configurationFiles = glob("{$path}/config/*.php");
        if (false === $configurationFiles) {
            throw new Exception(\sprintf(
                "Could not access files for the %s pattern",
                $configurationFiles
            ));
        }

        foreach ($configurationFiles as $file) {
            $configuration = require $file;
            $values[basename($file, '.php')] = $configuration;
        }
        return new Configuration($values, $path);
    }
}
