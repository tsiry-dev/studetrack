<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleRepository extends Command
{
    protected $signature = 'make:module-repository
                            {module : Module name}
                            {name : Model name}';

    protected $description = 'Create a repository, contract and register their binding';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        if (
            ! preg_match('/^[A-Z][A-Za-z0-9]*$/', $module) ||
            ! preg_match('/^[A-Z][A-Za-z0-9]*$/', $name)
        ) {
            $this->components->error('Invalid module or model name.');

            return self::FAILURE;
        }

        $modulePath = app_path("Modules/{$module}");

        $contractName = "{$name}RepositoryInterface";
        $repositoryName = "Eloquent{$name}Repository";
        $providerName = "{$module}ServiceProvider";

        $contractDirectory = "{$modulePath}/Contracts";
        $repositoryDirectory = "{$modulePath}/Repositories";
        $providerDirectory = "{$modulePath}/Providers";

        $contractPath = "{$contractDirectory}/{$contractName}.php";
        $repositoryPath = "{$repositoryDirectory}/{$repositoryName}.php";
        $providerPath = "{$providerDirectory}/{$providerName}.php";

        $modelPath = "{$modulePath}/Models/{$name}.php";

        $providersFile = base_path('bootstrap/providers.php');

        // Validate model.
        if (! File::exists($modelPath)) {
            $this->components->error("Model not found: {$modelPath}");

            return self::FAILURE;
        }

        // Prevent overwriting existing files.
        if (File::exists($contractPath) || File::exists($repositoryPath)) {
            $this->components->error(
                'The contract or repository already exists.'
            );

            return self::FAILURE;
        }

        if (! File::exists($providersFile)) {
            $this->components->error(
                'bootstrap/providers.php not found.'
            );

            return self::FAILURE;
        }

        $contractNamespace = "App\\Modules\\{$module}\\Contracts";
        $repositoryNamespace = "App\\Modules\\{$module}\\Repositories";
        $providerNamespace = "App\\Modules\\{$module}\\Providers";
        $modelNamespace = "App\\Modules\\{$module}\\Models\\{$name}";

        // Generate Contract.
        $contractContent = <<<PHP
<?php

namespace {$contractNamespace};

use {$modelNamespace};
use Illuminate\\Database\\Eloquent\\Collection;

interface {$contractName}
{
    public function findAll(): Collection;

    public function findById(int \$id): ?{$name};

    public function create(array \$data): {$name};

    public function update(int \$id, array \$data): {$name};

    public function delete(int \$id): bool;
}

PHP;

        // Generate Repository.
        $repositoryContent = <<<PHP
<?php

namespace {$repositoryNamespace};

use {$modelNamespace};
use {$contractNamespace}\\{$contractName};
use Illuminate\\Database\\Eloquent\\Collection;

class {$repositoryName} implements {$contractName}
{
    public function findAll(): Collection
    {
        return {$name}::query()
            ->latest()
            ->get();
    }

    public function findById(int \$id): ?{$name}
    {
        return {$name}::query()->find(\$id);
    }

    public function create(array \$data): {$name}
    {
        return {$name}::query()->create(\$data);
    }

    public function update(int \$id, array \$data): {$name}
    {
        \$model = {$name}::query()->findOrFail(\$id);

        \$model->update(\$data);

        return \$model->refresh();
    }

    public function delete(int \$id): bool
    {
        \$model = {$name}::query()->find(\$id);

        return \$model ? (bool) \$model->delete() : false;
    }
}

PHP;

        // Create directories.
        File::ensureDirectoryExists($contractDirectory);
        File::ensureDirectoryExists($repositoryDirectory);
        File::ensureDirectoryExists($providerDirectory);

        // Generate Contract.
        if (File::put($contractPath, $contractContent) === false) {
            $this->components->error('Unable to create contract.');

            return self::FAILURE;
        }

        // Generate Repository.
        if (File::put($repositoryPath, $repositoryContent) === false) {
            File::delete($contractPath);

            $this->components->error('Unable to create repository.');

            return self::FAILURE;
        }

        // Create or update module provider.
        if (! $this->registerBinding(
            $providerPath,
            $providerNamespace,
            $providerName,
            $contractNamespace,
            $contractName,
            $repositoryNamespace,
            $repositoryName
        )) {
            File::delete($contractPath);
            File::delete($repositoryPath);

            return self::FAILURE;
        }

        // Register module provider in Laravel.
        if (! $this->registerModuleProvider(
            $providersFile,
            $providerNamespace,
            $providerName
        )) {
            File::delete($contractPath);
            File::delete($repositoryPath);

            return self::FAILURE;
        }

        $this->components->info(
            'Contract and Repository created successfully.'
        );

        $this->line("Contract:   {$contractPath}");
        $this->line("Repository: {$repositoryPath}");
        $this->line("Provider:   {$providerPath}");

        $this->components->info(
            'Repository binding registered successfully.'
        );

        return self::SUCCESS;
    }

    /**
     * Create or update module ServiceProvider.
     */
    protected function registerBinding(
        string $providerPath,
        string $providerNamespace,
        string $providerName,
        string $contractNamespace,
        string $contractName,
        string $repositoryNamespace,
        string $repositoryName
    ): bool {
        // Create provider if it does not exist.
        if (! File::exists($providerPath)) {
            $content = <<<PHP
<?php

namespace {$providerNamespace};

use Illuminate\\Support\\ServiceProvider;

class {$providerName} extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public \$bindings = [
        \\{$contractNamespace}\\{$contractName}::class
            => \\{$repositoryNamespace}\\{$repositoryName}::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}

PHP;

            return File::put($providerPath, $content) !== false;
        }

        $content = File::get($providerPath);

        // Ensure bindings property exists.
        if (! preg_match('/public\s+\$bindings\s*=\s*\[/s', $content)) {
            $content = preg_replace_callback(
                '/class\s+' . preg_quote($providerName, '/') .
                '\s+extends\s+ServiceProvider\s*\{/m',
                fn ($matches) => $matches[0] . "\n\n    /**\n     * @var array<class-string, class-string>\n     */\n    public \$bindings = [];\n",
                $content,
                1,
                $count
            );

            if ($count !== 1) {
                $this->components->error(
                    "Unable to add bindings property to {$providerName}."
                );

                return false;
            }
        }

        // Add binding if it does not already exist.
        if (! Str::contains($content, "\\{$contractNamespace}\\{$contractName}::class")) {
            $binding = <<<PHP
        \\{$contractNamespace}\\{$contractName}::class
            => \\{$repositoryNamespace}\\{$repositoryName}::class,

PHP;

            $content = preg_replace_callback(
               '/(public\s+\$bindings\s*=\s*\[)(.*?)(\];)/s',
                fn ($matches) => $matches[1]
                    . $matches[2]
                    . "\n"
                    . $binding
                    . $matches[3],
                $content,
                1,
                $count
            );

            if ($count !== 1) {
                $this->components->error(
                    "Unable to add binding to {$providerName}."
                );

                return false;
            }
        }

        // Ensure register() exists.
        if (! preg_match('/public\s+function\s+register\s*\(/', $content)) {
            $content = $this->addProviderMethod(
                $content,
                $providerName,
                'register'
            );

            if ($content === null) {
                $this->components->error('Unable to add register() method.');

                return false;
            }
        }

        // Ensure boot() exists without replacing its content.
        if (! preg_match('/public\s+function\s+boot\s*\(/', $content)) {
            $content = $this->addProviderMethod(
                $content,
                $providerName,
                'boot'
            );

            if ($content === null) {
                $this->components->error('Unable to add boot() method.');

                return false;
            }
        }

        if (File::put($providerPath, $content) === false) {
            $this->components->error(
                "Unable to update {$providerName}."
            );

            return false;
        }

        return true;
    }

    /**
     * Add a missing method to the module provider.
     */
    protected function addProviderMethod(
        string $content,
        string $providerName,
        string $method
    ): ?string {
        $content = preg_replace_callback(
            '/class\s+' . preg_quote($providerName, '/') .
            '\s+extends\s+ServiceProvider\s*\{/m',
            fn ($matches) => $matches[0]
                . "\n\n    public function {$method}(): void\n    {\n        //\n    }\n",
            $content,
            1,
            $count
        );

        return $count === 1 ? $content : null;
    }

    /**
     * Register module provider in bootstrap/providers.php.
     */
    protected function registerModuleProvider(
        string $providersFile,
        string $providerNamespace,
        string $providerName
    ): bool {
        $content = File::get($providersFile);

        $providerReference = "\\{$providerNamespace}\\{$providerName}::class";

        // Prevent duplicate registration.
        if (Str::contains($content, $providerReference)) {
            return true;
        }

        $content = preg_replace_callback(
            '/return\s*\[/',
            fn ($matches) => $matches[0]
                . "\n    {$providerReference},",
            $content,
            1,
            $count
        );

        if ($count !== 1) {
            $this->components->error(
                'Could not locate the providers array in bootstrap/providers.php.'
            );

            return false;
        }

        if (File::put($providersFile, $content) === false) {
            $this->components->error(
                'Unable to update bootstrap/providers.php.'
            );

            return false;
        }

        return true;
    }
}
