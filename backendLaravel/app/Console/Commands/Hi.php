<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:hi {name:Nombre de usuario} {--lastName=:Apellidos opcionales} {--uppercase:Mayusculas?}')]
#[Description('Muestra un saludo')]
class Hi extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name=$this->argument("name");
   
        $lastName=$this->option("lastName");
        $uppercase=$this->option("uppercase");
        
        $message="Hola {$name} {$lastName}";
        if($uppercase){
            $message=strtoupper($message);
        }

        $this->info($message);
    }
}
