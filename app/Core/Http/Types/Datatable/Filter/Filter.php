<?php

namespace App\Core\Http\Types\Datatable\Filter;

use Carbon\Carbon;
use App\Core\Dto\FilterDto;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use App\Core\Constants\Model\FilterConstants;

abstract class Filter
{
    protected ?string $filterName = null;
    protected string|array|int|null|Carbon $value = null;

    public function __construct(
        protected string $title,
        protected string $filterKey,
        protected ?FilterDto $dto = null,
        protected string $clause = FilterConstants::TYPE_EQUALS,
        protected string $name = 'filter',
        protected array $mapping = [],
        protected ?array $options = [],
    ) {
        if (is_null($dto)) {
            $this->setDefaultDto();
        }
        $this->castValue($this->dto);
    }

    public static function make(
        string $title,
        string $filterKey,
        ?FilterDto $dto,
        string $clause = FilterConstants::TYPE_EQUALS,
        string $name = 'filter',
        array $mapping = [],
        array $options = [],
    ): self {
        return new static($title, $filterKey, $dto, $clause, $name, $mapping, $options);
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getFilterKey(): string
    {
        return $this->filterKey;
    }

    public function getDto(): ?FilterDto
    {
        return $this->dto;
    }

    public function value(string|array|int|null|Carbon $value): self
    {
        $this->value = $value;
        return $this;
    }

    public function hasValue(): bool
    {
        return !is_null($this->value);
    }

    public function filterable(?string $filterName = null): self
    {
        $this->filterName = $filterName;
        return $this;
    }

    public function getFilterName(): ?string
    {
        return $this->filterName;
    }

    protected function clauseTranslation(): string
    {
        return __('datatable/filter.clause.' . $this->clause);
    }

    protected function setDefaultDto(): void
    {
        $this->dto = FilterDto::make(
            $this->filterKey,
            null,
            $this->clause,
        );
    }

    abstract public function renderSetValues(): string;

    abstract public function renderFilter(): string|View|Factory;

    abstract protected function castValue(FilterDto $dto): void;
}
