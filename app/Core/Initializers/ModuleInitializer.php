<?php

namespace App\Core\Initializers;

class ModuleInitializer
{
    /**
     * @var string[]
     */
    private array $moduleNamespaces = [];

    public function __construct()
    {
        $this->moduleNamespaces = $this->getModuleNamespaces();
    }

    /**
     * @param string[] $except
     * @return string[]
     */
    public function getClasses(string $subNamespace, array $exceptModules = []): array
    {
        $fullNamespaces = [];

        foreach ($this->moduleNamespaces as $namespace) {
            if (in_array(basename($namespace), $exceptModules)) {
                continue;
            }

            $fullNamespace = $namespace . '\\' . $subNamespace;

            if (!class_exists($fullNamespace)) {
                continue;
            }

            $fullNamespaces[] = $fullNamespace;
        }

        return $fullNamespaces;
    }

    /**
     * @param string[] $exceptModules
     * @return string[]
     */
    public function getClassesInDirectory(string $subNamespace, array $exceptModules = []): array
    {
        $fullNamespaces = [];

        foreach ($this->moduleNamespaces as $namespace) {
            $moduleName = basename(str_replace('\\', '/', $namespace));

            if (in_array($moduleName, $exceptModules)) {
                continue;
            }

            $modulePath = app_path($moduleName . '/' . str_replace('\\', '/', $subNamespace));

            if (!is_dir($modulePath)) {
                continue;
            }

            $files = glob($modulePath . '/*.php');
            $namespacePrefix = $namespace . '\\' . $subNamespace;

            foreach ($files as $file) {
                $className = pathinfo($file, PATHINFO_FILENAME);
                $fullClassName = $namespacePrefix . '\\' . $className;

                if (class_exists($fullClassName)) {
                    $fullNamespaces[] = $fullClassName;
                }
            }
        }

        return $fullNamespaces;
    }

    /**
     * @return string[]
     */
    public static function getModuleNames(): array
    {
        $modulesPath = app_path();

        if (!is_dir($modulesPath)) {
            return [];
        }

        $directories = glob($modulesPath . '/*', GLOB_ONLYDIR);

        return array_map(fn($dir) => basename($dir), $directories);
    }

    /**
     * @return string[]
     */
    private function getModuleNamespaces(): array
    {
        $modulesPath = app_path();

        if (!is_dir($modulesPath)) {
            return [];
        }

        $directories = glob($modulesPath . '/*', GLOB_ONLYDIR);

        return array_map(fn($dir) => 'App\\' . basename($dir), $directories);
    }
}
