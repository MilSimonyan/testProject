<?php

declare(strict_types=1);

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    /**
     * @var \Illuminate\Database\Eloquent\Model
     */
    protected Model $model;

    /**
     * @return mixed
     */
    public function all(): mixed
    {
        return $this->model->all();
    }

    /**
     * @param $id
     *
     * @return mixed
     */
    public function find($id): mixed
    {
        return $this->model->findOrFail($id);
    }

    /**
     * @param array $data
     *
     * @return mixed
     */
    public function create(array $data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * @param       $model
     * @param array $data
     *
     * @return mixed
     */
    public function update($model, array $data): mixed
    {
        return $model->update($data);
    }

    /**
     * @param $model
     *
     * @return mixed
     */
    public function delete($model): mixed
    {
        return $model->delete();
    }
}