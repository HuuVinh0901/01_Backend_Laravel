<?php
namespace App\Repositories\Interfaces;
interface IBaseRepository
{
    public function all();
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    // public function deleteById(int $id);
     public function deleteByUuid(string $uuid);
}