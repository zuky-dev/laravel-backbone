<?php

namespace App\Core\Filament\Commands;

use App\Core\Filament\Commands\Concerns\HasModule;
use Filament\Tables\Commands\MakeTableCommand as BaseMakeTableCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'make:filament-table', aliases: [
    'filament:table',
])]
class MakeTableCommand extends BaseMakeTableCommand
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
        return $this->handleWithModule(function (): int {
            $this->useModuleModelNamespaceByDefault();

            return parent::handle();
        });
    }
}
