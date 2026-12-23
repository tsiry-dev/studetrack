<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // $this->call([
        //     WaveCategorySeeder::class
        // ]);

                // 1. Créer les rôles
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $formateurRole = Role::firstOrCreate([
            'name' => 'formateur',
            'guard_name' => 'web',
        ]);

        $studentRole = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => 'web',
        ]);

        // 2. Créer les utilisateurs
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password'),
            ]
        );

        $formateur = User::firstOrCreate(
            ['email' => 'formateur@gmail.com'],
            [
                'name' => 'Formateur',
                'password' => Hash::make('password'),
            ]
        );

        $student = User::firstOrCreate(
            ['email' => 'student@gmail.com'],
            [
                'name' => 'Étudiant',
                'password' => Hash::make('password'),
            ]
        );

        // 3. Attribuer les rôles
        $admin->syncRoles([$adminRole]);
        $formateur->syncRoles([$formateurRole]);
        $student->syncRoles([$studentRole]);

        // $admin = User::create([
        //     'name' => 'administrateur',
        //     'email' => 'admin@gmail.com',            
        // ]);
        
    }
}
