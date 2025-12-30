<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

abstract class BaseService
{
    /**
     * Find a model by ID or throw a not found exception.
     *
     * @param string $modelClass
     * @param int $id
     * @return Model
     * @throws ModelNotFoundException
     */
    protected function findModelOrFail(string $modelClass, int $id): Model
    {
        return $modelClass::findOrFail($id);
    }

    /**
     * Update a model with the given data.
     *
     * @param Model $model
     * @param array $data
     * @return Model
     */
    protected function updateModel(Model $model, array $data): Model
    {
        $model->fill($data);
        $model->save();

        return $model;
    }
}
