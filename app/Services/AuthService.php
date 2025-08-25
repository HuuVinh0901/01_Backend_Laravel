<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function generateLoginResponse(User $user, bool $isRemember = false): array
    {
        $expiresAt = $isRemember
            ? now()->addDays(30)
            : now()->addHours(2);

        $token = $user->createToken('api_token', ['*'], $expiresAt);

        return [
            'token' => $token->plainTextToken,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role ? $user->role->name : null,
            'expires_at' => $expiresAt->timestamp,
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
                'role_id' => $data['role_id'],
            ];
            Log::info($userData);
            $user = $this->userRepository->create($userData);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role'  => $user->role?->name,
            ];
        });
    }
}
