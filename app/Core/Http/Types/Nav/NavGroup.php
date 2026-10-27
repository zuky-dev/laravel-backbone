<?php

namespace App\Core\Http\Types\Nav;

class NavGroup extends NavItem
{
    protected string $type = 'group';

    /**
     * @param NavItem[] $children
     */
    public function __construct(
        protected string $name,
        protected array $children = [],
        protected ?string $rule = null
    ) {}

    /**
     * @param NavItem[] $children
     */
    public static function make(
        string $name,
        array $children,
        ?string $rule = null
    ): NavGroup {
        return new self($name, $children, $rule);
    }

    /**
     * @return NavItem[]
     */
    public function getChildren(): array
    {
        return $this->children;
    }
}
