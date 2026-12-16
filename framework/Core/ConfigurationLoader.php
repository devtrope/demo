<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Core\Exception\ConfigurationFilesPatternException;

/**
 * Search for the configuration files on the project configuration directory
 * and load them in the Configuration class to be retrieved and used in the framework
 */
final class ConfigurationLoader
{
    /**
     * @param string $path
     * @throws ConfigurationFilesPatternException
     * @return Configuration
     */
    public function load(string $path): Configuration
    {
        $values = [];
        $configurationFiles = glob("{$path}/config/*.php");
        if (false === $configurationFiles) {
            throw new ConfigurationFilesPatternException(\sprintf(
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
