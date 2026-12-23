<?php

namespace App\Modules\Category\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class WaveCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $categories = [
        //     'Développement Web',
        //     'Développement Mobile',
        //     'Développement Desktop',
        //     'Développement Python',
        //     'Développement Java',
        //     'Développement .NET / C#',
        //     'Développement Backend',
        //     'Développement Frontend',
        //     'Développement Full Stack',
        //     'Intelligence Artificielle & Machine Learning',
        // ];

        // foreach ($categories as $category) {
        //     DB::table('category_waves')->updateOrInsert(
        //         ['title' => $category],
        //         [
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ]
        //     );
        // }

        // $permissions = [
        //     'categories.view',
        //     'categories.create',
        //     'categories.update',
        //     'categories.delete',
        // ];

        // foreach ($permissions as $permission) {
        //     Permission::firstOrCreate([
        //         'name' => $permission,
        //         'guard_name' => 'web',
        //     ]);
        // }

        $admin = Role::findByName('admin');
        $formateur = Role::findByName('formateur');

        $admin->syncPermissions([
            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',
        ]);

        $formateur->syncPermissions([
            'categories.view',
        ]);

    }
}
