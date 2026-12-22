<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModulePolicy extends Command
{
    protected $signature = 'make:module-policy
                            {module : Module name}
                            {name : Model name}';

    protected $description = 'Create a policy inside a module and register it automatically';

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

        $policyName = "{$name}Policy";

        $directory = app_path("Modules/{$module}/Policies");
        $file = "{$directory}/{$policyName}.php";

        // Resolve model.
        $modelNamespace = "App\\Modules\\{$module}\\Models\\{$name}";
        $modelPath = app_path("Modules/{$module}/Models/{$name}.php");

        // Special case: global User model.
        if ($module === 'User' && $name === 'User') {
            $modelNamespace = 'App\\Models\\User';
            $modelPath = app_path('Models/User.php');
        }

        if (! File::exists($modelPath)) {
            $this->components->error("Model not found: {$modelPath}");

            return self::FAILURE;
        }

        if (File::exists($file)) {
            $this->components->error("Policy {$policyName} already exists.");

            return self::FAILURE;
        }

        $namespace = "App\\Modules\\{$module}\\Policies";
        $policyClass = "{$namespace}\\{$policyName}";

        $modelImport = $modelNamespace === 'App\\Models\\User'
            ? ''
            : "use {$modelNamespace};";

        $modelType = $name;

        $content = <<<PHP
<?php

namespace {$namespace};

use App\\Models\\User;
{$modelImport}

class {$policyName}
{
    public function viewAny(User \$user): bool
    {
        return false;
    }

    public function view(User \$user, {$modelType} \$model): bool
    {
        return false;
    }

    public function create(User \$user): bool
    {
        return false;
    }

    public function update(User \$user, {$modelType} \$model): bool
    {
        return false;
    }

    public function delete(User \$user, {$modelType} \$model): bool
    {
        return false;
    }

    public function restore(User \$user, {$modelType} \$model): bool
    {
        return false;
    }

    public function forceDelete(User \$user, {$modelType} \$model): bool
    {
        return false;
    }
}

PHP;

        File::ensureDirectoryExists($directory);

        if (File::put($file, $content) === false) {
            $this->components->error('Unable to create the policy.');

            return self::FAILURE;
        }

        // Register policy in its module provider.
        if (! $this->registerPolicy($module, $modelNamespace, $policyClass)) {
            File::delete($file);

            return self::FAILURE;
        }

        $this->components->info("Policy created: {$file}");
        $this->components->info("Policy registered: {$policyClass}");

        return self::SUCCESS;
    }

    /**
     * Register the policy in the module ServiceProvider.
     */
    protected function registerPolicy(
        string $module,
        string $modelNamespace,
        string $policyClass
    ): bool {
        $providerDirectory = app_path("Modules/{$module}/Providers");

        $providerName = "{$module}ServiceProvider";
        $providerPath = "{$providerDirectory}/{$providerName}.php";
        $providerNamespace = "App\\Modules\\{$module}\\Providers";

        File::ensureDirectoryExists($providerDirectory);

        // Create provider if it does not exist.
        if (! File::exists($providerPath)) {
            $providerContent = <<<PHP
<?php

namespace {$providerNamespace};

use Illuminate\Support\ServiceProvider;

class {$providerName} extends ServiceProvider
{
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

            if (File::put($providerPath, $providerContent) === false) {
                $this->components->error('Unable to create module ServiceProvider.');

                return false;
            }
        }

        $content = File::get($providerPath);

        // Check whether the provider already registers this policy.
        $registration = "Gate::policy(\\{$modelNamespace}::class, \\{$policyClass}::class);";

        if (! Str::contains($content, $registration)) {
            // Add Gate import.
            $gateImport = 'use Illuminate\Support\Facades\Gate;';

            if (! preg_match(
                '/^use\s+Illuminate\\\\Support\\\\Facades\\\\Gate\s*;/m',
                $content
            )) {
                $content = preg_replace_callback(
                    '/^namespace\s+' . preg_quote($providerNamespace, '/') . '\s*;/m',
                    fn ($matches) => $matches[0] . "\n\n" . $gateImport,
                    $content,
                    1,
                    $count
                );

                if ($count !== 1) {
                    $this->components->error('Unable to add Gate import.');

                    return false;
                }
            }

            // Insert registration inside boot().
            $content = preg_replace_callback(
                '/public\s+function\s+boot\s*\(\s*\)\s*(?::\s*void)?\s*\{/m',
                fn ($matches) => $matches[0]
                    . "\n        {$registration}",
                $content,
                1,
                $count
            );

            if ($count !== 1) {
                $this->components->error('Unable to find boot() in module provider.');

                return false;
            }

            if (File::put($providerPath, $content) === false) {
                $this->components->error('Unable to update module ServiceProvider.');

                return false;
            }
        }

        // Register module provider in Laravel.
        return $this->registerModuleProvider($providerName, $providerNamespace);
    }

    /**
     * Register the module provider in bootstrap/providers.php.
     */
    protected function registerModuleProvider(
        string $providerName,
        string $providerNamespace
    ): bool {
        $providersPath = base_path('bootstrap/providers.php');

        if (! File::exists($providersPath)) {
            $this->components->error('bootstrap/providers.php not found.');

            return false;
        }

        $content = File::get($providersPath);

        $providerClass = "\\{$providerNamespace}\\{$providerName}::class";

        // Prevent duplicate registration.
        if (Str::contains($content, $providerClass)) {
            return true;
        }

        // Add provider to the returned array.
        $content = preg_replace_callback(
            '/return\s+\[/',
            fn ($matches) => $matches[0] . "\n    {$providerClass},",
            $content,
            1,
            $count
        );

        if ($count !== 1) {
            $this->components->error(
                'Unable to register module provider in bootstrap/providers.php.'
            );

            return false;
        }

        if (File::put($providersPath, $content) === false) {
            $this->components->error('Unable to update bootstrap/providers.php.');

            return false;
        }

        return true;
    }
}
