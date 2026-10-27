<?php

namespace App\Core\Initializers;

class AppModuleRegistrar
{
    /**
     * @var string[]
     */
    private array $modulePaths = [];

    public function __construct()
    {
        $this->modulePaths = $this->getModulePaths();
    }

    /**
     * @return string[]
     */
    public function getPaths(string $subpath): array
    {
        $fullPaths = [];

        foreach ($this->modulePaths as $path) {
            $fullPath = $path . '/' . $subpath;

            if (!is_dir($fullPath)) {
                continue;
            }

            $fullPaths[] = $fullPath;
        }

        return $fullPaths;
    }

    /**
     * @return string[]
     */
    private function getModulePaths(): array
    {
        $modulesPath = app_path();

        return is_dir($modulesPath) ? glob($modulesPath . '/*', GLOB_ONLYDIR) : [];
    }
}
