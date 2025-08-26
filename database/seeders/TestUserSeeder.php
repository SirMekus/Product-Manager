<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Emmy Boy',
            'email' => 'emmy@example.com',
        ]);
        $user->uuid = 'user-1234-5678-9012';
        $user->save();
    }
}
