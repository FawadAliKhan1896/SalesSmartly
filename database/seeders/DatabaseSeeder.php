<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $superAdminRole = \App\Models\Role::create([
            'name' => 'Super Admin',
            'slug' => 'super_admin',
        ]);

        \App\Models\Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        \App\Models\Role::create([
            'name' => 'Sales Agent',
            'slug' => 'sales_agent',
        ]);

        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@salesmartly.com',
            'password' => bcrypt('password'),
            'role_id' => $superAdminRole->id,
        ]);

        // Seed Template Categories
        $categories = ['Greeting', 'Follow-up', 'Offer', 'Reminder', 'Support', 'Closing'];
        foreach ($categories as $cat) {
            \App\Models\TemplateCategory::create(['name' => $cat]);
        }
    }
}
