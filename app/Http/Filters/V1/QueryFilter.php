<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected Builder $builder;

    protected Request $request;

    // Allowed columns for sorting.
    protected array $sortable = [];

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->request->all() as $key => $value) {
            if (
                $key !== 'apply' &&
                !str_starts_with($key, '_') &&
                method_exists($this, $key)
            ) {
                $this->$key($value);
            }
        }

        return $this->builder;
    }

    /**
     * Sort records using allowed columns.
     *
     * sort=name       ASC
     * sort=-name      DESC
     * sort=name,-address  Multiple columns
     */
    protected function sort(string $value): void
    {
        $sortAttributes = explode(',', $value);

        foreach ($sortAttributes as $attribute) {
            $direction = str_starts_with($attribute, '-')
                ? 'desc'
                : 'asc';

            $attribute = ltrim($attribute, '-');

            if (!array_key_exists($attribute, $this->sortable)) {
                continue;
            }

            $columnName = $this->sortable[$attribute];

            $this->builder->orderBy($columnName, $direction);
        }
    }
}
