<?php

namespace App\Core\Console\DynamicConfig;

use Illuminate\Console\Command;
use App\Core\Services\DynamicConfigService;
use App\Core\Traits\Model\DynamicConfigTrait;

class DynamicConfigStoreCommand extends Command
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
    protected $signature = 'dynamic-config:store {name} {label} {type} {--enums=*} {--value=} {--default-value=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Stores Dynamic Config';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = strtoupper($this->argument('type'));

        $config = $this->service->create([
            'name' => $this->argument('name'),
            'label' => $this->argument('label'),
            'type' => $type,
            'enums' => $this->option('enums'),
            'value' => $this->resolveValue($type, $this->option('value')),
            'default_value' => $this->resolveValue($type, $this->option('default-value')),
        ]);

        $this->line("DynamicConfig: Created config with name: $config->name");
    }
}
