<?php

namespace App\Core\Http\Types\Nav;

class NavLink extends NavItem
{
    protected string $type = 'link';

    public function __construct(
        protected string $name,
        protected string $route,
        protected array $args = [],
        protected ?string $icon = null,
        protected ?string $rule = null
    ) {}

    public static function make(
        string $name,
        string $route,
        array $args = [],
        ?string $icon = null,
        ?string $rule = null
    ): NavLink {
        return new self($name, $route, $args, $icon, $rule);
    }

    public function getRoute(): string
    {
        return $this->route;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getArgs(): array
    {
        return $this->args;
    }
}
