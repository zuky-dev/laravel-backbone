<?php

namespace App\Core\Traits\Model;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

/**
 * For the models where `name` is a code used in the source code and people see the translated `title` and `description`
 *
 * @mixin Model
 *
 * @property string $name
 * @property ?string $title in the current language
 * @property ?string $description in the current language
 * @property-read string $label
 */
trait HasTranslatedTextsTrait
{
    use HasTranslations;

    /**
     * @var string[]
     */
    public array $translatable = ['title', 'description'];

    protected function label(): Attribute
    {
        return Attribute::get(fn(): string => $this->title ?: $this->name);
    }
}
