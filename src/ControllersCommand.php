<?php

namespace Grafite\Auth;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Symfony\Component\Finder\SplFileInfo;

class ControllersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:controllers {--force : Overwrite existing controllers}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scaffold the authentication controllers';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        if (! is_dir($directory = app_path('Http/Controllers/Auth'))) {
            mkdir($directory, 0755, true);
        }

        $filesystem = new Filesystem;

        collect($filesystem->allFiles(__DIR__.'/stubs/auth-controllers'))
            ->each(function (SplFileInfo $file) use ($filesystem) {
                $name = Str::replaceLast('.stub', '.php', $file->getFilename());
                $target = app_path('Http/Controllers/Auth/'.$name);

                if ($filesystem->exists($target) && ! $this->option('force')) {
                    $this->warn("The [{$name}] controller already exists. Use --force to overwrite it.");

                    return;
                }

                $filesystem->copy($file->getPathname(), $target);
            });

        $this->info('Authentication controllers generated successfully.');
    }
}
