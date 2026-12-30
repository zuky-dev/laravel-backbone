<?php

namespace App\Core\Filament\Commands;

use App\Core\Filament\Commands\Concerns\HasModule;
use Filament\Commands\MakeResourceCommand as BaseMakeResourceCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'make:filament-resource', aliases: [
    'filament:make-resource',
    'filament:resource',
])]
class MakeResourceCommand extends BaseMakeResourceCommand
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

    /**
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

    /**
     * The --model option calls make:model, which cannot fill the {{ module }}
     * placeholder in stubs/model.stub, so the module generator is used instead.
     *
     * @param  string  $command
     * @param  array<string, mixed>  $arguments
     */
    public function callSilently($command, array $arguments = [])
    {
        if ($command === 'make:model') {
            return parent::callSilently('make:module:model', [
                ...$arguments,
                'module' => $this->module,
            ]);
        }

        return parent::callSilently($command, $arguments);
    }
}
