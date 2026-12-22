<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleDTO extends Command
{
    protected $signature = 'make:module-dto
                            {module : Module name}
                            {name : DTO class name}';

    protected $description = 'Create a DTO inside a module';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        // Automatically append DTO suffix.
        $name = Str::endsWith($name, 'DTO')
            ? $name
            : "{$name}DTO";

        // Validate class name.
        if (! preg_match('/^[A-Z][A-Za-z0-9]*DTO$/', $name)) {
            $this->components->error('Invalid DTO class name.');

            return self::FAILURE;
        }

        $directory = app_path("Modules/{$module}/DTOs");
        $file = "{$directory}/{$name}.php";

        // Prevent overwriting existing files.
        if (File::exists($file)) {
            $this->components->error("DTO {$name} already exists.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($directory);

        $namespace = "App\\Modules\\{$module}\\DTOs";

        $content = <<<PHP
<?php

namespace {$namespace};

class {$name}
{
    public function __construct(
        // Define your DTO properties here.
        // Example:
        // public readonly string \$title,
        // public readonly ?string \$description,
        // public readonly int \$userId,
    ) {}

    /**
     * Create a DTO instance from an array.
     *
     * Example:
     * \$dto = self::fromArray([
     *     'title' => 'Laravel Training',
     *     'description' => 'Laravel and React training',
     *     'userId' => 1,
     * ]);
     */
    public static function fromArray(array \$data): self
    {
        return new self(
            // Map array values to constructor properties.
            // Example:
            // title: \$data['title'],
            // description: \$data['description'] ?? null,
            // userId: \$data['userId'],
        );
    }

    /**
     * Convert the DTO into an array.
     *
     * Example:
     * \$data = \$dto->toArray();
     */
    public function toArray(): array
    {
        return [
            // Map constructor properties to array keys.
            // Example:
            // 'title' => \$this->title,
            // 'description' => \$this->description,
            // 'userId' => \$this->userId,
        ];
    }
}

PHP;

        File::put($file, $content);

        $this->components->info("DTO created successfully: {$file}");

        return self::SUCCESS;
    }
}
