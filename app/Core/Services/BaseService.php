<?php

namespace App\Core\Services;

use App\Core\Dto\SortDto;
use App\Core\Dto\FilterDto;
use App\Core\Models\AbstractModel;
use App\Core\Traits\Model\HasSort;
use App\Core\Traits\Model\HasFilter;
use App\Core\Traits\Model\HasSearch;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Models\Logs\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @template TModel of AbstractModel|AbstractAuthenticatable
 */
abstract class BaseService
{
    /**
     * @var string[] $beforeCreateMethods
     */
    protected static array $beforeCreateMethods = [];
    public const BEFORE_CREATE_METHODS = 'beforeCreateMethods';

    /**
     * @var string[] $createMethods
     */
    protected static array $createMethods = [];
    public const CREATE_METHODS = 'createMethods';

    /**
     * @var string[] $beforeUpdateMethods
     */
    protected static array $beforeUpdateMethods = [];
    public const BEFORE_UPDATE_METHODS = 'beforeUpdateMethods';

    /**
     * @var string[] $updateMethods
     */
    protected static array $updateMethods = [];
    public const UPDATE_METHODS = 'updateMethods';

    /**
     * @var string[] $deleteMethods
     */
    protected static array $deleteMethods = [];
    public const DELETE_METHODS = 'deleteMethods';

    /**
     * @var string[] $forceDeleteMethods
     */
    protected static array $forceDeleteMethods = [];
    public const FORCE_DELETE_METHODS = 'forceDeleteMethods';

    /**
     * @var string[] $renewMethods
     */
    protected static array $renewMethods = [];
    public const RENEW_METHODS = 'renewMethods';

    protected const METHOD_TYPES = [
        self::CREATE_METHODS,
        self::UPDATE_METHODS,
        self::DELETE_METHODS,
        self::FORCE_DELETE_METHODS,
        self::RENEW_METHODS
    ];

    protected static $traitInitializers = [];

    /**
     * @var TModel $model
     */
    protected AbstractModel|AbstractAuthenticatable|Activity $model;

    public function __construct(
        AbstractModel|AbstractAuthenticatable|Activity $model
    ) {
        $this->model = $model;

        static::bootTraits();
        $this->initializeTraits();
    }

    protected static function bootTraits(): void
    {
        $class = static::class;

        static::$traitInitializers[$class] = [];

        foreach (class_uses_recursive($class) as $trait) {
            if (method_exists($class, $method = 'initialize' . class_basename($trait))) {
                static::$traitInitializers[$class][] = $method;

                static::$traitInitializers[$class] = array_unique(
                    static::$traitInitializers[$class]
                );
            }
        }
    }

    protected function initializeTraits(): void
    {
        foreach (static::$traitInitializers[static::class] as $method) {
            $this->{$method}();
        }
    }

    /**
     * @param TModel|null $model
     */
    protected function executeMethods(
        string $methodArrayName,
        AbstractModel|AbstractAuthenticatable|Activity|null $model,
        ?array $data = null,
        bool $modelCanBeNull = false
    ): void {
        if (
            (!is_null($model) || $modelCanBeNull) &&
            in_array($methodArrayName, self::METHOD_TYPES)
        ) {
            foreach (self::${$methodArrayName} as $method) {
                $this->{$method}($model, $data);
            }
        }
    }

    /**
     * @param string|string[] $method
     */
    protected static function addToMethods(string $methodArrayName, string|array $method): void
    {
        if (in_array($methodArrayName, static::METHOD_TYPES)) {
            if (is_string($method)) {
                self::${$methodArrayName}[] = $method;
            } else {
                self::${$methodArrayName}[] = array_merge(self::${$methodArrayName}, $method);
            }
        }
    }

    /**
     * @param string|string[] $with
     * @param SortDto[]|SortDto $sort
     * @param FilterDto[]|FilterDto $filter
     * @return Collection<TModel>|LengthAwarePaginator<TModel>|null
     */
    public function all(
        bool $paginate = false,
        array|SortDto $sort = [],
        array|FilterDto $filter = [],
        ?string $search = null,
        bool $trashed = false,
        bool $withTrashed = false,
        string|array $with = [],
        ?string $pageName = null,
        ?int $pageSize = null
    ): Collection|LengthAwarePaginator|null {
        $query = $this->model->with($with);

        $modelTraits = class_uses_recursive($this->model::class);

        if (in_array(HasSort::class, $modelTraits)) {
            $query->sort($sort);
        }

        if (in_array(HasFilter::class, $modelTraits)) {
            $query->filter($filter);
        }

        if (!is_null($search) && in_array(HasSearch::class, $modelTraits)) {
            $query->search($search);
        }

        if ($trashed && in_array(SoftDeletes::class, $modelTraits)) {
            $query->onlyTrashed();
        }

        if ($withTrashed && in_array(SoftDeletes::class, $modelTraits)) {
            $query->withTrashed();
        }

        if ($paginate) {

            /**
             * @var LengthAwarePaginator<TModel> $paginatedResult
             */
            $paginatedResult = $query->paginate(
                $pageSize ?? config('paginator.defaultResults'),
                pageName: $pageName ?? 'page'
            )->withQueryString();

            return $paginatedResult;
        }

        return $query->get();
    }

    /**
     * @return TModel
     */
    public function create(array $data): Model
    {
        $this->executeMethods(self::BEFORE_CREATE_METHODS, null, $data, true);
        $model = $this->model->create($data);
        $this->executeMethods(self::CREATE_METHODS, $model, $data);

        return $model;
    }

    /**
     * @param TModel|null $model
     * @return TModel|null
     */
    public function update(
        AbstractModel|AbstractAuthenticatable|Activity|null $model,
        array $data
    ): AbstractModel|AbstractAuthenticatable|Activity|null {
        if (is_null($model)) {
            return null;
        }

        $this->executeMethods(self::BEFORE_UPDATE_METHODS, $model, $data, true);
        $model->update($data);
        $this->executeMethods(self::UPDATE_METHODS, $model, $data);

        return $model;
    }

    /**
     * @param TModel|null $model
     */
    public function delete(AbstractModel|AbstractAuthenticatable|Activity|null $model): ?bool
    {
        if (is_null($model)) {
            return $model;
        }

        $trashed = is_a($model, SoftDeletes::class) && $model->trashed();

        if ($trashed) {
            $this->executeMethods(self::FORCE_DELETE_METHODS, $model);
            $model->forceDelete();
        } else {
            $this->executeMethods(self::DELETE_METHODS, $model);
            $model->delete();
        }

        return $trashed;
    }

    /**
     * @param TModel|null $model
     * @return TModel|null
     */
    public function renew(
        AbstractModel|AbstractAuthenticatable|Activity|null $model
    ): AbstractModel|AbstractAuthenticatable|Activity|null {
        if (is_null($model) || !is_a($model, SoftDeletes::class)) {
            return $model;
        }

        if ($model->trashed()) {
            $model->restore();

            $this->executeMethods(self::RENEW_METHODS, $model);
        }

        return $model;
    }
}
