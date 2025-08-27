<?php

namespace App\Repositories;

use App\Constants\PaginationConstants;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * @template TModel of \Illuminate\Database\Eloquent\Model
 */
abstract class BaseRepository implements BaseRepositoryInterface
{
    /**
     * @var TModel
     */
    protected $model;

    /**
     * BaseRepository constructor.
     *
     * @param TModel $model
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * @param array $columns
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function all($columns = ['*']): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->all($columns);
    }

    /**
     * @param int $id
     * @param array $columns
     * @param array $relations
     * @return TModel
     */
    public function find(int $id, array $columns = ['*'], array $relations = []): Model
    {
        return $this->model->with($relations)->findOrFail($id, $columns);
    }

    /**
     * @param array $data
     * @return TModel
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * @param int $id
     * @param array $data
     * @return TModel
     */
    public function update(int $id, array $data): Model
    {
        $record = $this->find($id);
        $record->update($data);
        return $record;
    }

    /**
     * Update multiple records by their IDs.
     *
     * @param string $field
     * @param array $ids
     * @param array $data
     * @return bool
     */
    public function updateMultiple(string $field, array $ids, array $data): bool
    {
        return $this->model->whereIn($field, $ids)->update($data) > 0;
    }

    /**
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $record = $this->find($id);
        return $record->delete();
    }

    /**
     * @param array $where
     * @param array $columns
     * @param array $relations
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findWhere(array $where, array $columns = ['*'], array $relations = []): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->with($relations)->where($where)->get($columns);
    }

    /**
     * @param array $where
     * @param array $columns
     * @param array $relations
     * @return TModel
     */
    public function findWhereFirst(array $where, array $columns = ['*'], array $relations = []): Model
    {
        return $this->model->with($relations)->where($where)->first($columns);
    }

    /**
     * @param array $data
     * @return bool
     */
    public function insert(array $data): bool
    {
        return $this->model->insert($data);
    }

    /**
     * Get a query builder instance with applied relations and filters.
     *
     * @param array $filters
     * @return Builder
     */
    public function getQuery(array $filters = []): Builder
    {
        $query = $this->model->newQuery();

        $this->applyRelations($query);
        $this->applyFilters($query, $filters);

        return $query;
    }

    /**
     * Get paginated results based on filters.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        $query = $this->getQuery($filters);

        $perPage = $filters[PaginationConstants::PER_PAGE_QUERY_KEY] ?? PaginationConstants::DEFAULT_PER_PAGE;
        $page = $filters[PaginationConstants::PAGE_QUERY_KEY] ?? PaginationConstants::DEFAULT_PAGE;

        return $query->paginate($perPage, ['*'], PaginationConstants::PAGE_QUERY_KEY, $page);
    }

    /**
     * Apply relationships to the query.
     *
     * @param Builder $query
     * @return Builder
     */
    abstract public function applyRelations(Builder $query): Builder;

    /**
     * Apply filters to the query.
     *
     * @param Builder $query
     * @param array $filters
     * @return Builder
     */
    abstract public function applyFilters(Builder $query, array $filters): Builder;

    /**
     * Delete records by field and values.
     *
     * @param string $field
     * @param array $values
     * @return int
     */
    public function deleteByField(string $field, array $values): int
    {
        return $this->model->whereIn($field, $values)->delete();
    }

    /**
     * Get comments within a specific range of IDs.
     *
     * @param string $field
     * @param array $ids
     * @return Collection
     */
    public function getInRange(string $field, array $ids): Collection
    {
        return $this->model->whereIn($field, $ids)->get();
    }
}
