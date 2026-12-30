<?php

namespace App\Core\Filament\Commands\Concerns;

use App\Core\Initializers\ModuleInitializer;
use Filament\Support\Commands\Exceptions\FailureCommandOutput;
use Illuminate\Support\Str;
use ReflectionClass;
use Symfony\Component\Console\Input\InputOption;

use function Laravel\Prompts\select;

/**
 * Adds a required --module option to a Filament make command and resolves
 * the module's Filament namespace, directory and Blade view location.
 */
trait HasModule
{
    protected string $module;

    protected function getModuleOption(): InputOption
    {
        return new InputOption(
            name: 'module',
            mode: InputOption::VALUE_REQUIRED,
            description: 'The module (directory in app/) to create the files in, such as [Core]',
        );
    }

    /**
     * @param  callable(): int  $handle
     */
    protected function handleWithModule(callable $handle): int
    {
        try {
            $this->configureModule();
        } catch (FailureCommandOutput) {
            return static::FAILURE;
        }

        return $handle();
    }

    protected function configureModule(): void
    {
        $modules = ModuleInitializer::getModuleNames();
        $available = implode(', ', $modules);
        $module = $this->option('module');

        if (blank($module)) {
            if (! $this->input->isInteractive()) {
                $this->components->error("The [--module] option is required. Available modules: {$available}.");

                throw new FailureCommandOutput;
            }

            $module = select(
                label: 'Which module would you like to create this in?',
                options: array_combine($modules, $modules),
            );
        }

        $matchedModule = collect($modules)
            ->first(fn (string $name): bool => strcasecmp($name, (string) $module) === 0);

        if ($matchedModule === null) {
            $this->components->error("The module [{$module}] does not exist. Available modules: {$available}.");

            throw new FailureCommandOutput;
        }

        $this->module = $matchedModule;
    }

    /**
     * Such as App\Core\Filament\Resources.
     */
    protected function getModuleNamespace(string $subNamespace): string
    {
        return app()->getNamespace() . "{$this->module}\\Filament\\{$subNamespace}";
    }

    /**
     * Such as app/Core/Filament/Resources.
     */
    protected function getModuleDirectory(string $subDirectory): string
    {
        return app_path("{$this->module}/Filament/{$subDirectory}");
    }

    /**
     * Models of a module live in App\{Module}\Models, unless --model-namespace says otherwise.
     */
    protected function useModuleModelNamespaceByDefault(): void
    {
        if (blank($this->option('model-namespace'))) {
            $this->input->setOption('model-namespace', app()->getNamespace() . "{$this->module}\\Models");
        }
    }

    /**
     * Used by schema, table, exporter and other component generators, which
     * would otherwise create the class in App\Filament\{path}.
     *
     * @return array{
     *     0: string,
     *     1: string,
     *     2: ?string,
     * }
     */
    protected function askForComponentLocation(string $path, string $question = 'Where would you like to create the component?'): array
    {
        $subNamespace = str_replace('/', '\\', $path);

        return [
            $this->getModuleNamespace($subNamespace),
            $this->getModuleDirectory($path),
            null,
        ];
    }

    /**
     * Filament resolves its stubs relative to the command's file, so point it
     * at the overridden Filament command instead of this one.
     */
    protected function getDefaultStubPath(): string
    {
        $reflectionClass = new ReflectionClass(get_parent_class($this));

        return (string) str($reflectionClass->getFileName())
            ->beforeLast('Commands')
            ->append('../stubs');
    }

    /**
     * Prefixes a Filament view name with the module, such as
     * filament.pages.settings => core.filament.pages.settings.
     *
     * @return array{
     *     0: string,
     *     1: string,
     * }
     */
    protected function getModuleViewLocation(string $view): array
    {
        $view = Str::kebab($this->module) . ".{$view}";

        return [
            $view,
            resource_path('views/' . str_replace('.', '/', $view) . '.blade.php'),
        ];
    }
}
