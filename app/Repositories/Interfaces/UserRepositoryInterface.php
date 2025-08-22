<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Support\Collection;

interface UserRepositoryInterface extends IBaseRepository
{
    public function findByEmail(string $email): ?User;
    public function searchUsers($keyword = null);
    // public function findWithRolesByUuid(string $uuid): ?User;
    public function getTopBuyersByQuantity(int $limit = 10, ?string $keyword = null): Collection;
    public function getTopBuyersBySpent(int $limit = 10, ?string $keyword = null): Collection;
}
