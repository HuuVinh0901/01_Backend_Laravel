<?php
namespace App\Repositories\Interfaces;
use App\Models\User;

interface UserRepositoryInterface extends IBaseRepository
{
    public function findByEmail(string $email): ?User;
    public function searchUsers($keyword = null);
    public function findWithRolesByUuid(string $uuid): ?User;
    public function getTopBuyers();
    
}