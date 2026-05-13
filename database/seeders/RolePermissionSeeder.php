<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $admin = Role::create(['name' => 'admin']);
        $petugas = Role::create(['name' => 'petugas']);
        $keluarga = Role::create(['name' => 'keluarga']);

        $permissions = [
            'lihat lansia',
            'tambah lansia',
            'edit lansia',
            'hapus lansia',
            'lihat notifikasi',
            'kelola user'
        ];

        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }

        $admin->givePermissionTo(Permission::all());

        $petugas->givePermissionTo([
            'lihat lansia',
            'tambah lansia',
            'edit lansia',
            'lihat notifikasi'
        ]);

        $keluarga->givePermissionTo([
            'lihat lansia',
            'lihat notifikasi'
        ]);
    }
}