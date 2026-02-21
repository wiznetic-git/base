<?php

namespace System\Bootstrap;

class Modules
{
    public static function register(): void
    {
        $root        = dirname(__DIR__, 4);
        $modulesPath = $root . '/app_modules';

        if (!is_dir($modulesPath)) {
            return;
        }

        $loader = require $root . '/vendor/autoload.php';

        foreach (glob($modulesPath . '/*', GLOB_ONLYDIR) as $moduleDir) {
            $name = basename($moduleDir);
            $loader->addPsr4($name . '\\', $moduleDir . '/app/');
        }

        foreach (glob($modulesPath . '/*', GLOB_ONLYDIR) as $moduleDir) {
            $name  = basename($moduleDir);
            $class = $name . '\\Bootstrap\\' . $name;

            if (class_exists($class) && method_exists($class, 'register')) {
                $class::register();
            }
        }
    }
}
