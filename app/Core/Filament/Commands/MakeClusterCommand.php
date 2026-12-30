<?php

namespace App\Core\Filament\Commands;

use App\Core\Filament\Commands\Concerns\HasModule;
use Filament\Commands\MakeClusterCommand as BaseMakeClusterCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'make:filament-cluster', aliases: [
    'filament:cluster',
    'filament:make-cluster',
])]
class MakeClusterCommand extends BaseMakeClusterCommand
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

    protected function configureClustersLocation(): void
    {
        $this->clustersNamespace = $this->getModuleNamespace('Clusters');
        $this->clustersDirectory = $this->getModuleDirectory('Clusters');
    }
}
