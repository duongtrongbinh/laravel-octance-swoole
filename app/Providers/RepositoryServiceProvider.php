<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;


class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $folderRepo = 'Repositories';
        $repositoryPath = app_path($folderRepo);
        $folders = File::directories($repositoryPath);

        foreach ($folders as $folder) {
            $folderName = basename($folder);
            $files = File::files($folder);

            foreach ($files as $file) {
                $fileName = $file->getFilename();

                if (strpos($fileName, 'Interface.php') !== false) {
                    $interface = "App\\{$folderRepo}\\{$folderName}\\" . str_replace('.php', '', $fileName);
                    $implementation = "App\\{$folderRepo}\\{$folderName}\\" . str_replace('Interface', '', str_replace('.php', '', $fileName));

                    if (class_exists($implementation)) {
                        $this->app->bind($interface, $implementation);
                    }
                }
            }
        }
    }

    public function boot(): void
    {
        //
    }
}
