<?php

namespace App\Core\Filament\Commands;

use App\Core\Filament\Commands\Concerns\HasModule;
use Filament\Schemas\Commands\MakeSchemaCommand as BaseMakeSchemaCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'make:filament-schema', aliases: [
    'filament:infolist',
    'filament:schema',
    'make:filament-infolist',
])]
class MakeSchemaCommand extends BaseMakeSchemaCommand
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
}
