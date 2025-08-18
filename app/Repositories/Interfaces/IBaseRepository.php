<?php

namespace App\Repositories\Interfaces;

interface IBaseRepository
{
    public function all();
    public function findById(int $id);
    public function findByUuid(string $uuid);
    public function getIdByUuid(string $uuid): ?int;
    public function create(array $data);
    public function updateByUuid(string $uuid, array $data);
    public function update(int $id, array $data);
    public function deleteByUuid(string $uuid);
    public function deleteById(string $uuid): bool;
}
