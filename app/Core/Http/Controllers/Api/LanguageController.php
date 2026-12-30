<?php

namespace App\Core\Http\Controllers\Api;

use App\Core\Http\Controllers\Controller;
use App\Core\Services\LanguageService;
use Illuminate\Http\JsonResponse;

/**
 * Languages and texts for the website, only the texts under `frontend.` are public
 */
class LanguageController extends Controller
{
    private const GROUP = 'frontend';

    public function __construct(private readonly LanguageService $languages) {}

    public function index(): JsonResponse
    {
        return response()->json(
            collect($this->languages->getActiveForFrontend())
                ->map(fn(string $name, string $code): array => ['code' => $code, 'name' => $name])
                ->values()
        );
    }

    public function translations(string $code): JsonResponse
    {
        abort_unless(isset($this->languages->getActiveForFrontend()[$code]), 404);

        $loader = app('translation.loader');

        // Texts missing in the language are filled from the fallback one
        $texts = array_replace_recursive(
            $loader->load($this->languages->getFallbackLocale(), self::GROUP),
            $loader->load($code, self::GROUP)
        );

        return response()->json((object) $texts);
    }
}
