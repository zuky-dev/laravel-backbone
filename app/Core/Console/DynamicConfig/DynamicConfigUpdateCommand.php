<?php

namespace App\Core\Console\DynamicConfig;

use App\Core\Models\DynamicConfig;
use App\Core\Services\DynamicConfigService;
use App\Core\Traits\Model\DynamicConfigTrait;
use Illuminate\Console\Command;

class DynamicConfigUpdateCommand extends Command
{
    use DynamicConfigTrait;

    public function __construct(
        private DynamicConfigService $service
    ) {
        parent::__construct();
    }

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature =
    'dynamic-config:update {name} {--name=} {--label=} {--type=} {--enums=*} {--value=} {--default-value=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates Dynamic Config';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $config = $this->service->findByName($name);

        $type = $this->option('type') ? strtoupper($this->option('type')) : $config->type;

        $config = $this->service->update($config, [
            'name' => $this->option('name') ?? $config->name,
            'name' => $this->option('label') ?? $config->label,
            'type' => $type,
            'enums' => $type !== DynamicConfig::TYPE_ENUM ?
                null : ($this->option('enums') ?? $config->enums),
            'value' => $type !== $config->type ?
                null : ($this->resolveValue($type, $this->option('value')) ?? $config->value),
            'default_value' => $this->resolveValue($type, $this->option('default-value')) ?? $config->default_value,
        ]);

        $this->line("DynamicConfig: Updated config with name: $config->name");
    }
}
