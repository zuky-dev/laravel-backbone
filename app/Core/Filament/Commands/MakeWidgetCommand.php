<?php

namespace App\Core\Filament\Commands;

use App\Core\Filament\Commands\Concerns\HasModule;
use Filament\Widgets\Commands\MakeWidgetCommand as BaseMakeWidgetCommand;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'make:filament-widget', aliases: [
    'filament:make-widget',
    'filament:widget',
])]
class MakeWidgetCommand extends BaseMakeWidgetCommand
{
    use HasModule;

    /**
     * @return array<InputOption>
     */
    protected function getOptions(): array
    {
        return [
            ...parent::getOptions(),
            $this->getModuleOption(),
        ];
    }

    public function handle(Filesystem $filesystem): int
    {
        return $this->handleWithModule(fn (): int => parent::handle($filesystem));
    }

    /**
     * Where to look for the resource when the widget belongs to one.
     *
     * @return array{
     *     0: string,
     *     1: string,
     * }
     */
    public function getResourcesLocation(string $question): array
    {
        return [
            $this->getModuleNamespace('Resources'),
            $this->getModuleDirectory('Resources'),
        ];
    }

    protected function configureWidgetsLocation(): void
    {
        // A widget in a resource lives next to it, Filament resolves that location.
        if (filled($this->resourceFqn)) {
            return;
        }

        $this->widgetsNamespace = $this->getModuleNamespace('Widgets');
        $this->widgetsDirectory = $this->getModuleDirectory('Widgets');
    }

    /**
     * @return array{
     *     0: string,
     *     1: string,
     * }
     */
    protected function askForViewLocation(string $view, string $question = 'Where would you like to create the Blade view?', ?string $defaultNamespace = null): array
    {
        return $this->getModuleViewLocation($view);
    }
}
