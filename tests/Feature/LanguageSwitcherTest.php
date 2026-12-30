<?php

namespace Tests\Feature;

use App\Core\Livewire\LanguageSwitcher;
use App\Core\Services\LanguageService;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LanguageSwitcherTest extends TestCase
{
    #[DataProvider('languages')]
    public function test_look_depends_on_the_number_of_languages(array $languages, bool $hasPills, bool $hasList): void
    {
        $this->mock(LanguageService::class)
            ->shouldReceive('getActiveForBackend')->andReturn($languages)
            ->shouldReceive('getTranslations')->andReturn([]);

        $html = Livewire::test(LanguageSwitcher::class)->html();

        $this->assertSame($hasPills, str_contains($html, 'fi-language-switcher-btn'));
        $this->assertSame($hasList, str_contains($html, 'fi-language-switcher-list'));
    }

    public static function languages(): array
    {
        $four = ['sk' => 'Slovenčina', 'en' => 'English', 'de' => 'Deutsch', 'cs' => 'Čeština'];

        return [
            'one' => [['sk' => 'Slovenčina'], false, false],
            'four' => [$four, true, false],
            'five' => [[...$four, 'pl' => 'Polski'], false, true],
        ];
    }
}
