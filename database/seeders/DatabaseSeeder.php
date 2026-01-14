<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            RoleSeeder::class,
        ]);

        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'eman2002mahdikhamees@gmail.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('Admin@123'), // غيّريها بعدين
            ]
        );

        $admin->assignRole('admin');
        $admin->createToken('admin-token')->plainTextToken;
    }
}
