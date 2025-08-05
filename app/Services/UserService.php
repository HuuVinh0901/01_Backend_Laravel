<?php
namespace App\Services;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function getAllUsers($keyword = null)
    {
        return $this->userRepository->searchUsers($keyword);
    }
}