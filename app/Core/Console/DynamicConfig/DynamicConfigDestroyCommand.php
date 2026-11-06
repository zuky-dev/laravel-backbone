<?php

namespace App\Core\Console\Commands\DynamicConfig;

use Illuminate\Console\Command;
use App\Core\Services\DynamicConfigService;

class DynamicConfigDestroyCommand extends Command
{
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
    protected $signature = 'dynamic-config:destroy {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Destroys Dynamic Config';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $config = $this->service->findByName($name);

        $this->service->delete($config);

        $this->line("DynamicConfig: Destroyed config with name: $name");
    }
}
