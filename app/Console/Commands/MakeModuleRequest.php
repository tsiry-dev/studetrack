<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleRequest extends Command
{
    protected $signature = 'make:module-request
                            {module : Module name}
                            {name : Request class name}';

    protected $description = 'Create a FormRequest inside a module';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        // Automatically append Request suffix.
        $name = Str::endsWith($name, 'Request')
            ? $name
            : "{$name}Request";

        // Validate class name.
        if (! preg_match('/^[A-Z][A-Za-z0-9]*Request$/', $name)) {
            $this->components->error('Invalid Request class name.');

            return self::FAILURE;
        }

        $directory = app_path("Modules/{$module}/Http/Requests");
        $file = "{$directory}/{$name}.php";

        // Prevent overwriting existing files.
        if (File::exists($file)) {
            $this->components->error("Request {$name} already exists.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($directory);

        $namespace = "App\\Modules\\{$module}\\Http\\Requests";

        $content = <<<PHP
<?php

namespace {$namespace};

use Illuminate\Foundation\Http\FormRequest;

class {$name} extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Example:
            // 'title' => ['required', 'string', 'max:255'],
            // 'description' => ['nullable', 'string'],
            // 'start_date' => ['required', 'date'],
            // 'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            // Example:
            // 'title.required' => 'The title is required.',
            // 'end_date.after_or_equal' => 'The end date must be after the start date.',
        ];
    }
}

PHP;

        File::put($file, $content);

        $this->components->info("Request created successfully: {$file}");

        return self::SUCCESS;
    }
}
