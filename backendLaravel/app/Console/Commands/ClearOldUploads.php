<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('app:clear-old-uploads')]
#[Description('Comando de mantenimiento, elimina basura temp')]
class ClearOldUploads extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //

        $folderpath = public_path("tempfiles");

        if (!File::files($folderpath)) {
            return $this->error("No se encontro la carpeta");
        }

        $files=File::files($folderpath);

        foreach($files as $file){
            File::delete($file);
            $this->info("Tarea de mntto ejecutada correctamente");

        }


        $this->info("Tarea completada");
        
    }
}
