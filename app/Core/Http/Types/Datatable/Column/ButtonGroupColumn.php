<?php

namespace App\Core\Http\Types\Datatable\Column;

use App\Core\Http\Types\Datatable\Column\Partials\Button;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Models\AbstractModel;
use App\Core\Models\Logs\Activity;

class ButtonGroupColumn extends Column
{
    /**
     * @param Button[] $buttons
     */
    public function __construct(
        protected string $title,
        protected array $buttons = [],
        protected string $classes = '',
    ) {}

    /**
     * @param Button[] $buttons
     */
    public static function make(string $title, array $buttons = [], string $classes = ''): self
    {
        return new self($title, $buttons, $classes);
    }

    public function render(AbstractModel|AbstractAuthenticatable|Activity $model): string
    {
        $buttons = '';
        foreach ($this->buttons as $button) {
            $buttons .= $button->render($model);
        }

        return view('components.dashboard.bootstrap.button-group', [
            'model' => $model,
            'classes' => $this->classes,
            'slot' => $buttons
        ]);
    }
}
