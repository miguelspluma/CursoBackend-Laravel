<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('mikes:hi')]
#[Description('Muestra un saludo')]
class Hi extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $this->info("Hola Rey");
    }
}
