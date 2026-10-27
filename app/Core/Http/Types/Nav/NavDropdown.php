<?php

namespace App\Core\Http\Types\Nav;

class NavDropdown extends NavItem
{
    protected string $type = 'dropdown';

    /**
     * @param NavItem[] $children
     */
    public function __construct(
        protected string $name,
        protected array $children = [],
        protected ?string $icon = null,
        protected ?string $like = null,
        protected ?string $rule = null
    ) {}

    /**
     * @param NavItem[] $children
     */
    public static function make(
        string $name,
        array $children,
        ?string $icon = null,
        ?string $like = null,
        ?string $rule = null
    ): NavDropdown {
        return new self($name, $children, $icon, $like, $rule);
    }

    /**
     * @return NavItem[]
     */
    public function getChildren(): array
    {
        return $this->children;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getLike(): ?string
    {
        return $this->like;
    }
}
