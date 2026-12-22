<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleModel extends Command
{
    protected $signature = 'make:module-model
                            {module : Module name}
                            {name : Model name}
                            {--m|migration : Create a migration}
                            {--f|factory : Create a factory}
                            {--s|seed : Create a seeder}';

    protected $description = 'Create a model inside a module';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        $directory = app_path("Modules/{$module}/Models");
        $file = "{$directory}/{$name}.php";

        if (File::exists($file)) {
            $this->components->error("Model {$name} already exists.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($directory);

        $namespace = "App\\Modules\\{$module}\\Models";

        $content = <<<PHP
        <?php

        namespace {$namespace};

        use Illuminate\Database\Eloquent\Model;

        class {$name} extends Model
        {
            //
        }

        PHP;

        File::put($file, $content);

        $this->components->info("Model created: {$file}");

        $table = Str::snake(Str::pluralStudly($name));

        if ($this->option('migration')) {
            $this->call('make:migration', [
                'name' => "create_{$table}_table",
            ]);
        }

        if ($this->option('factory')) {
            $this->call('make:factory', [
                'name' => "{$name}Factory",
                '--model' => "{$namespace}\\{$name}",
            ]);
        }

        if ($this->option('seed')) {
            $this->call('make:seeder', [
                'name' => "{$name}Seeder",
            ]);
        }

        return self::SUCCESS;
    }
}
