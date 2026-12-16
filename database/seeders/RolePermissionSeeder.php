<?php

namespace Database\Seeders;

use App;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = ['menu-admin', 'menu-mahasiswa', 'menu-role'. 'menu-user'];
        foreach ($menus as $m) Permission::firstOrCreate(['name' => $m]);

        $admin = Role::firstOrCreate(['name'=>'admin']);
        $admin -> syncPermission($menus);

        Role::firstOrCreate(['name' => 'mahasiswa']);
        
        $user = User::firstOrCreate(
            ['email' => 'admin@example.test'],
            ['name' => 'admin', 'password' => Hash::make('password')]
        );

        $user->assignRole('admin');
    }
}
