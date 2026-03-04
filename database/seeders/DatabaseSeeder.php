<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         $agentRole = Role::create(['name' => 'agent']);
        // User::factory(10)->create();
      /*  $adminRole = Role::create(['name' => 'admin']);
        $agentRole = Role::create(['name' => 'agent']);
        $staffRole = Role::create(['name' => 'staff']);

        $userAdmin = User::create([
            'name' => 'Shimbuli',
            'email' => 'hilia@IchMummy.com',
            'password' => bcrypt('IchMummy'),
        ]);
        $userAgent= User::create([
            'name' => 'Fenny',
            'email' => 'Fenny@silverstonenam.com',
            'password' => bcrypt('fennyuhuy'),
        ]);*/
           $userAgent= User::create([
            'name' => 'Vicky',
            'email' => 'Vicky@IchMummy.com',
            'password' => bcrypt('IchMummy'),
        ]);

      //  $userAdmin->assignRole($adminRole);
        $userAgent->assignRole($agentRole);
      //  $userStaff->assignRole($staffRole);
/*
        User::factory()->create([
            'name' => 'Shimbuli',
            'email' => 'hilia@IchMummy.com',
        ]);*/

    }
}
