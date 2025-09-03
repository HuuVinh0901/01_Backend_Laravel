<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        // tạo role trước
        $role = Role::create(['name' => 'User']);

        // tạo user đầy đủ
        $user = User::create([
            'name' => 'Nguyen Van A',
            'email' => 'nguyenvana@example.com',
            'user_name' => 'nguyenvana',
            'role_id' => $role->id,
            'password' => bcrypt('password123'),
            'uuid' => \Illuminate\Support\Str::uuid(),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'result' => [
                    'token',
                    'name',
                    'email',
                    'role',
                    'expires_at'
                ]
            ]);
    }

    /** @test */
    public function user_cannot_login_with_invalid_password()
    {
        $role = Role::create(['name' => 'User']);

        $user = User::create([
            'name' => 'Nguyen Van B',
            'email' => 'nguyenvanb@example.com',
            'user_name' => 'nguyenvanb',
            'role_id' => $role->id,
            'password' => bcrypt('password123'),
            'uuid' => \Illuminate\Support\Str::uuid(),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422);
    }
}
