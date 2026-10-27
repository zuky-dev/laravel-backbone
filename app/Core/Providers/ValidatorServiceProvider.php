<?php

namespace App\Core\Providers;

use App\Core\Rules\User\MatchCurrentPasswordRule;
use App\Core\Rules\ValidatorExtendableRule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class ValidatorServiceProvider extends ServiceProvider
{
    /**
     * @var string[]
     */
    private const RULES = [
        MatchCurrentPasswordRule::class
    ];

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
