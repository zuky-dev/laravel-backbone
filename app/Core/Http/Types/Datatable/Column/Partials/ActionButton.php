<?php

namespace App\Core\Http\Types\Datatable\Column\Partials;

use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Constants\Dashboard\TableConstants;

class ActionButton extends AbstractButton
{
    /**
     * @param string[] $attributes
     */
    public function __construct(
        protected string $name = '',
        protected string $type = 'primary',
        protected ?string $methodName = null,
        protected string $modelIdentifier = 'id',
        protected ?string $icon = null,
        protected string $classes = '',
        protected array $attributes = []
    ) {}

    /**
     * @param string[] $attributes
     */
    public static function make(
        string $name = '',
        string $type = 'primary',
        ?string $methodName = null,
        string $modelIdentifier = 'id',
        ?string $icon = null,
        string $classes = '',
        array $attributes = []
    ): self {
        return new self($name, $type, $methodName, $modelIdentifier, $icon, $classes, $attributes);
    }

    public function render(AbstractModel|AbstractAuthenticatable $model): string
    {
        $slot = $this->name;

        if ($this->icon) {
            $slot = view('components.dashboard.bootstrap.icon', [
                'icon' => $this->icon,
                'classes' => empty($slot) ? '' : 'me-1'
            ]) . (empty($slot) ? '' : "<span>$slot</span>");
        }

        $modelId = $model?->{$this->modelIdentifier}; // Safe access with null check

        return view('components.dashboard.bootstrap.action-button', [
            'attributes' => $this->attributes,
            'type' => $this->type,
            'classes' => $this->classes,
            'slot' => $slot,
            'methodName' => $this->methodName,
            'modelId' => $modelId
        ])->render();
    }
}
