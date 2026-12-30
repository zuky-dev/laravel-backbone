<?php

namespace App\Core\Filament\Commands;

use App\Core\Filament\Commands\Concerns\HasModule;
use Filament\Commands\MakePageCommand as BaseMakePageCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'make:filament-page', aliases: [
    'filament:make-page',
    'filament:page',
])]
class MakePageCommand extends BaseMakePageCommand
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

    public function handle(): int
    {
        return $this->handleWithModule(fn (): int => parent::handle());
    }

    /**
     * Where to look for the resource when the page belongs to one.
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

    protected function configurePagesLocation(): void
    {
        // A page in a resource or cluster lives next to it, Filament resolves that location.
        if (filled($this->resourceFqn) || filled($this->clusterFqn)) {
            return;
        }

        $this->pagesNamespace = $this->getModuleNamespace('Pages');
        $this->pagesDirectory = $this->getModuleDirectory('Pages');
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
