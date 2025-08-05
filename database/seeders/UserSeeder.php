<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Vinh', 'Tuan', 'Nam', 'An', 'Huy', 'Khoa', 'Linh', 'Phuc', 'Bao', 'Long',
            'Minh', 'Duc', 'Nghia', 'Kien', 'Thang', 'Phong', 'Son', 'Quang', 'Tam', 'Trung'
        ];

        foreach ($names as $index => $name) {
            User::create([
                'name' => $name,
                'user_name' => strtolower($name) . rand(100, 999),
                'email' => strtolower($name) . '@example.com',
                'password' => Hash::make('123456'),
            ]);
        }
    }
}
