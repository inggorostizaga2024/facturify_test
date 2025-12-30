<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Miguel', 'email' => 'miguel@facturify.com', 'password' => 'pass123'],
            ['name' => 'Alice',  'email' => 'alice@facturify.com',  'password' => 'secret123'],
            ['name' => 'Lucero',    'email' => 'lu@facturify',    'password' => 'secret'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make($u['password']),
                ]
            );
        }
        // User::factory()->count(10)->create();
    }
}
