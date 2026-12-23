<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

#[Signature('make:module-seeder {module} {name}')]
#[Description('Create a seeder inside a module')]
class MakeModuleSeeder extends Command
{
    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        // Validate seeder name
        if (!Str::endsWith($name, 'Seeder')) {
            $name .= 'Seeder';
        }

        $directory = app_path("Modules/{$module}/Seeders");
        $filePath = "{$directory}/{$name}.php";

        // Prevent duplicate seeder
        if (File::exists($filePath)) {
            $this->components->error("Seeder {$name} already exists.");

            return self::FAILURE;
        }

        // Create directory if it doesn't exist
        File::ensureDirectoryExists($directory);

        // Generate seeder content
        $namespace = "App\\Modules\\{$module}\\Seeders";

        $content = <<<PHP
<?php

namespace {$namespace};

use Illuminate\Database\Seeder;

class {$name} extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
    }
}

PHP;

        File::put($filePath, $content);

        $this->components->info("Seeder {$name} created successfully.");

        $this->line("Path: {$filePath}");

        return self::SUCCESS;
    }
}
