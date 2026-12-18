<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = ['lihat-pendaftaran', 'kelola-pendaftaran'];
        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $mahasiswa = Role::firstOrCreate(['name' => 'mahasiswa']);
        $mahasiswa->syncPermissions(['lihat-pendaftaran']);

        $userAdmin = User::firstOrCreate(
            ['email' => 'admin@example.test'],
            ['name' => 'Admin Bootcamp', 'password' => Hash::make('password')]
        );
        $userAdmin->syncRoles(['admin']);

        $userMhs = User::firstOrCreate(
            ['email' => 'mahasiswa@example.test'],
            ['name' => 'Peserta Contoh', 'password' => Hash::make('password')]
        );
        $userMhs->syncRoles(['mahasiswa']);
    }
}