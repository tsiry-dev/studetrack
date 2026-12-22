<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleController extends Command
{
    protected $signature = 'make:module-controller
                            {module : Module name}
                            {name : Controller class name}';

    protected $description = 'Create a controller inside a module';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        if (! Str::endsWith($name, 'Controller')) {
            $name .= 'Controller';
        }

        $directory = app_path("Modules/{$module}/Http/Controllers");

        $file = "{$directory}/{$name}.php";

        $namespace = "App\\Modules\\{$module}\\Http\\Controllers";

        if (File::exists($file)) {
            $this->components->error("Controller {$name} already exists.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($directory);

        $content = <<<PHP
<?php

namespace {$namespace};

use App\Http\Controllers\Controller;

class {$name} extends Controller
{
    //
}

PHP;

        File::put($file, $content);

        $this->components->info("Controller created successfully: {$file}");

        return self::SUCCESS;
    }
}
