<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleResource extends Command
{
    protected $signature = 'make:module-resource
                            {module : Module name}
                            {name : Resource class name}';

    protected $description = 'Create a Resource inside a module';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        // Automatically append Resource suffix.
        $name = Str::endsWith($name, 'Resource')
            ? $name
            : "{$name}Resource";

        // Validate class name.
        if (! preg_match('/^[A-Z][A-Za-z0-9]*Resource$/', $name)) {
            $this->components->error('Invalid Resource class name.');

            return self::FAILURE;
        }

        $directory = app_path("Modules/{$module}/Http/Resources");
        $file = "{$directory}/{$name}.php";

        // Prevent overwriting existing files.
        if (File::exists($file)) {
            $this->components->error("Resource {$name} already exists.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($directory);

        $namespace = "App\\Modules\\{$module}\\Http\\Resources";

        $content = <<<PHP
<?php

namespace {$namespace};

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class {$name} extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request \$request): array
    {
        return [
            // Example:
            // 'id' => \$this->id,
            // 'title' => \$this->title,
            // 'description' => \$this->description,
            // 'created_at' => \$this->created_at?->toISOString(),
        ];
    }
}

PHP;

        File::put($file, $content);

        $this->components->info("Resource created successfully: {$file}");

        return self::SUCCESS;
    }
}
