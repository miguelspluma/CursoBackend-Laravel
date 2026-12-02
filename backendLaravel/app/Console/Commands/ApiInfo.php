<?php

namespace App\Console\Commands;

use App\ExternalService\ApiService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Override;

#[Signature('app:api-info')]
#[Description('Cnsultar api tercera')]
class ApiInfo extends Command
{
    /**
     * Execute the console command.
     */

   
    public function __construct(protected ApiService $apiService)
    {
        return parent::__construct(); //se ocupa siempre que quieres obtener cosas que estan inyectadas
    }
    public function handle()
    {
        //

        $jsonString=json_encode($this->apiService->getData());

        $this->info($jsonString);

    }
}
