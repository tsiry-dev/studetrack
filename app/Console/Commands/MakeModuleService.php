<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleService extends Command
{
    protected $signature = 'make:module-service
                            {module : Module name}
                            {name : Service name}';

    protected $description = 'Create a service inside a module';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        // Automatically append Service suffix.
        $name = Str::endsWith($name, 'Service')
            ? $name
            : "{$name}Service";

        if (! preg_match('/^[A-Z][A-Za-z0-9]*Service$/', $name)) {
            $this->components->error('Invalid service name.');

            return self::FAILURE;
        }

        // Derive the repository contract name.
        $repositoryName = Str::beforeLast($name, 'Service');
        $contractName = "{$repositoryName}RepositoryInterface";

        $contractNamespace = "App\\Modules\\{$module}\\Contracts";
        $contractPath = app_path(
            "Modules/{$module}/Contracts/{$contractName}.php"
        );

        // Contract must exist before generating the service.
        if (! File::exists($contractPath)) {
            $this->components->error(
                "Contract {$contractName} not found. Create it first."
            );

            return self::FAILURE;
        }

        $directory = app_path("Modules/{$module}/Services");
        $file = "{$directory}/{$name}.php";

        if (File::exists($file)) {
            $this->components->error("Service {$name} already exists.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($directory);

        $namespace = "App\\Modules\\{$module}\\Services";

        $propertyName = Str::camel($repositoryName);

        $content = <<<PHP
<?php

namespace {$namespace};

use {$contractNamespace}\\{$contractName};

class {$name}
{
    public function __construct(
        private readonly {$contractName} \${$propertyName},
    ) {}

    // Add your business logic here.

    // Example:
    // public function findAll()
    // {
    //     return \$this->{$propertyName}->findAll();
    // }
}

PHP;

        File::put($file, $content);

        $this->components->info(
            "Service created successfully: {$file}"
        );

        return self::SUCCESS;
    }
}
