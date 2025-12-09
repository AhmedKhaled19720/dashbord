<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions first
        $this->call([
            RolesAndPermissionsSeeder::class,
            ServiceSeeder::class,
            EngineeringAndDesignSeeder::class,
            HangarsSeeder::class,
            PrefabSeeder::class,
            MetalWorksSeeder::class,
            DoorsSeeder::class,
            DashSettingSeeder::class,
            FirefightingSeeder::class,
            HVACSeeder::class,
            VRFSeeder::class,
            MedicalGasSeeder::class,
            ProjectsSeeder::class,
            BlogsSeeder::class,
            FAQsSeeder::class,
            OutputsSeeder::class,
            MethodologySeeder::class,
        ]);

        // Create or update super admin user
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('123'),
            ]
        );

        // Set code if not exists
        if (!$superAdmin->code) {
            $superAdmin->code = generateUserCode();
            $superAdmin->save();
        }

        // Assign super_admin role to the user (sync to ensure it's assigned)
        if (!$superAdmin->hasRole('super_admin')) {
            $superAdmin->assignRole('super_admin');
        }

        // Create or update admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('123'),
            ]
        );

        // Set code if not exists
        if (!$admin->code) {
            $admin->code = generateUserCode();
            $admin->save();
        }

        // Assign admin role to the user (sync to ensure it's assigned)
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}
