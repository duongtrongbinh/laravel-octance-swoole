<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface BaseRepositoryInterface
{
    /**
     * @param array $columns
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function all(array $columns = ['*']): Collection;

    /**
     * @param int $id
     * @param array $columns
     * @param array $relations
     * @return Model
     */
    public function find(int $id, array $columns = ['*'], array $relations = []): Model;

    /**
     * @param array $data
     * @return Model
     */
    public function create(array $data): Model;

    /**
     * @param int $id
     * @param array $data
     * @return Model
     */
    public function update(int $id, array $data): Model;

    /**
     * Update multiple records by their IDs.
     *
     * @param string $field
     * @param array $ids
     * @param array $data
     * @return bool
     */
    public function updateMultiple(string $field, array $ids, array $data): bool;

    /**
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;

    /**
     * @param array $where
     * @param array $columns
     * @param array $relations
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findWhere(array $where, array $columns = ['*'], array $relations = []): Collection;

    /**
     * @param array $where
     * @param array $columns
     * @param array $relations
     * @return Model
     */
    public function findWhereFirst(array $where, array $columns = ['*'], array $relations = []): Model;

    /**
     * @param array $data
     * @return bool
     */
    public function insert(array $data): bool;

    /**
     * Get a query builder instance for the model.
     *
     * @param array $filters
     * @return Builder
     */
    public function getQuery(array $filters = []): Builder;

    /**
     * Get paginated results.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator;

    /**
     * Apply filters to the query.
     *
     * @param Builder $query
     * @param array $filters
     * @return Builder
     */
    public function applyFilters(Builder $query, array $filters): Builder;

    /**
     * Apply relationships to the query.
     *
     * @param Builder $query
     * @return Builder
     */
    public function applyRelations(Builder $query): Builder;

    /**
     * Delete records by field and values.
     *
     * @param string $field
     * @param array $values
     * @return int
     */
    public function deleteByField(string $field, array $values): int;

    /**
     * Get records in a specified range.
     *
     * @param string $field
     * @param array $values
     * @return Collection
     */
    public function getInRange(string $field, array $values): Collection;
}
