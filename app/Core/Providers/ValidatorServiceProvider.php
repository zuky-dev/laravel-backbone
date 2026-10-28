<?php

namespace App\Core\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class ValidatorServiceProvider extends ServiceProvider
{
    /**
     * @var string[]
     */
    private const RULES = [];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->extendValidator();
    }

    private function extendValidator(): void
    {
        foreach (self::RULES as $ruleClass) {
            Validator::extend($ruleClass::NAME, "$ruleClass@validate");
        }
    }
}
