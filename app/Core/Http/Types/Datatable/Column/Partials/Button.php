<?php

namespace App\Core\Http\Types\Datatable\Column\Partials;

use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Constants\Dashboard\TableConstants;

class Button extends AbstractButton
{
    /**
     * @param string[] $attributes
     */
    public function __construct(
        protected string $name = '',
        protected string $type = 'primary',
        protected ?string $route = null,
        protected array $routeArgs = [],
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
        ?string $route = null,
        array $routeArgs = [],
        ?string $icon = null,
        string $classes = '',
        array $attributes = []
    ): self {
        return new self($name, $type, $route, $routeArgs, $icon, $classes, $attributes);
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

        $routeArgs = $this->routeArgs;

        TableConstants::switchUseModel($routeArgs, $model);

        return view('components.dashboard.bootstrap.button', [
            'href' => is_null($this->route) ? null : route($this->route, $routeArgs),
            'attributes' => $this->attributes,
            'type' => $this->type,
            'classes' => $this->classes,
            'slot' => $slot
        ]);
    }
}
