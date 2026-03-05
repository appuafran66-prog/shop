<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Create core roles
        $roles = ['Super Admin', 'Admin', 'Manager', 'Vendor', 'Cashier'];
        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r]);
        }

        // Example permissions (expand as needed)
        $perms = ['manage products', 'manage orders', 'manage vendors', 'view reports'];
        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        // Assign broad permissions to Admin / Super Admin
        $admin = Role::where('name', 'Admin')->first();
        $super = Role::where('name', 'Super Admin')->first();
        if ($admin) {
            $admin->givePermissionTo($perms);
        }
        if ($super) {
            $super->givePermissionTo(Permission::all());
        }
    }
}
