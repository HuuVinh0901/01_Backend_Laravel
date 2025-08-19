<?php

namespace App\Repositories;

use App\Repositories\Interfaces\IBaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

abstract class BaseRepository implements IBaseRepository
{
    protected Model $model;

    public function __construct()
    {
        $this->model = $this->getModelInstance();
    }

    // Bắt buộc các class con phải trả về tên class Model cụ thể
    abstract public function getModel(): string;

    protected function getModelInstance(): Model
    {
        return app($this->getModel());
    }

    public function all()
    {
        return $this->model->all();
    }

    public function findById(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function findByUuid(string $uuid)
    {
        return $this->model->where('uuid', $uuid)->firstOrFail();
    }
    public function getIdByUuid(string $uuid): ?int
    {
        $model = $this->model->where('uuid', $uuid)->first(['id']);
        return $model?->id;
    }
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $model = $this->model->where('id', $id)->firstOrFail();

        if (!$model) {
            return null;
        }

        $model->update($data);

        return $model;
    }
    public function updateByUuid(string $uuid, array $data)
    {
        $model = $this->model->where('uuid', $uuid)->firstOrFail();

        if (!$model) {
            return null;
        }

        $model->update($data);

        return $model;
    }
    public function deleteByUuid(string $uuid): bool
    {
        $model = $this->model->where('uuid', $uuid)->first();

        if (!$model) {
            return false; 
        }

        return $model->delete();
    }
    public function deleteById(string $id): bool
    {
       $model = $this->model->where('id', $id)->firstOrFail();
        return $model->delete();
    }
}
