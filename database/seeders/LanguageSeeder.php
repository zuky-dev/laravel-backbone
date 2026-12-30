<?php

namespace Database\Seeders;

use App\Core\Models\Language;
use App\Core\Services\LanguageService;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(LanguageService $service): void
    {
        foreach (['sk', 'en'] as $code) {
            Language::firstOrCreate(
                ['code' => $code],
                ['name' => $service->getNativeName($code), 'active_be' => true, 'active_fe' => true]
            );
        }
    }
}
