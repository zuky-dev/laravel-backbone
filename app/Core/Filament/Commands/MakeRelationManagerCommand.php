<?php

namespace App\Core\Filament\Commands;

use App\Core\Filament\Commands\Concerns\HasModule;
use Filament\Commands\MakeRelationManagerCommand as BaseMakeRelationManagerCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'make:filament-relation-manager', aliases: [
    'filament:make-relation-manager',
    'filament:relation-manager',
])]
class MakeRelationManagerCommand extends BaseMakeRelationManagerCommand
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
     * Where to look for the resource; the relation manager is created next to it.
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
}
