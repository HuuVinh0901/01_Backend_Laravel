<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function generateLoginResponse(User $user): array
    {
        $tokenResult = $user->createToken('api_token', [], now()->addHours(2));
        $token = $tokenResult->plainTextToken;

        return [
            'token' => $token,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->pluck('name'),
        ];
    }
    public function register(array $data): array
    {
        // Kiểm tra email đã tồn tại chưa
        if ($this->userRepository->findByEmail($data['email'])) {
            throw ValidationException::withMessages([
                'email' => ['Email already exists.'],
            ]);
        }

        return DB::transaction(function () use ($data) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'user_name' => $data['user_name'],
                'password' => Hash::make($data['password']),
            ];

            $user = $this->userRepository->create($userData);

            // Gán role_id (nếu có)
            if (isset($data['role_id'])) {
                $user->roles()->attach($data['role_id']);
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name'),
            ];
        });
    }
   
}
