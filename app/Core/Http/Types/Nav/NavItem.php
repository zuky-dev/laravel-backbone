<?php

namespace App\Core\Http\Types\Nav;

abstract class NavItem
{
    protected string $type;
    protected string $name;
    protected ?string $rule;

    public function getType(): string
    {
        return $this->type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRule(): ?string
    {
        return $this->rule;
    }
}
