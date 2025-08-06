<?php

namespace App\Repositories\Interfaces;

interface IBaseRepository
{
    public function all();
    public function findById(int $id);
    public function findByUuid(string $uuid);
    public function create(array $data);
    public function update(string $uuid, array $data);
    public function deleteByUuid(string $uuid);
}
