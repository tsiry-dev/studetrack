<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleMail extends Command
{
    protected $signature = 'make:module-mail
                            {module : Module name}
                            {name : Mail name}';

    protected $description = 'Create a Mailable inside a module';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $name = Str::studly($this->argument('name'));

        if (
            ! preg_match('/^[A-Z][A-Za-z0-9]*$/', $module) ||
            ! preg_match('/^[A-Z][A-Za-z0-9]*$/', $name)
        ) {
            $this->components->error('Invalid module or mail name.');

            return self::FAILURE;
        }

        $mailName = Str::endsWith($name, 'Mail')
            ? $name
            : "{$name}Mail";

        $namespace = "App\\Modules\\{$module}\\Mail";

        $directory = app_path("Modules/{$module}/Mail");
        $file = "{$directory}/{$mailName}.php";

        if (File::exists($file)) {
            $this->components->error(
                "Mail {$mailName} already exists."
            );

            return self::FAILURE;
        }

        $content = <<<PHP
<?php

namespace {$namespace};

use Illuminate\\Bus\\Queueable;
use Illuminate\\Contracts\\Queue\\ShouldQueue;
use Illuminate\\Mail\\Mailable;
use Illuminate\\Mail\\Mailables\\Content;
use Illuminate\\Mail\\Mailables\\Envelope;
use Illuminate\\Queue\\SerializesModels;

class {$mailName} extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '{$name}',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.{$module}.{$name}',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

PHP;

        File::ensureDirectoryExists($directory);

        if (File::put($file, $content) === false) {
            $this->components->error('Unable to create Mailable.');

            return self::FAILURE;
        }

        $this->components->info("Mailable created: {$file}");

        return self::SUCCESS;
    }
}
