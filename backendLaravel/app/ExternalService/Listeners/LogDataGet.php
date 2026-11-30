<?php

namespace App\ExternalService\Listeners;

use App\ExternalService\Events\DataGet;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogDataGet
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(DataGet $event): void
    {
        //que datos va a tomar, en este caso toma un array con los logs
        Log::info("Datos obtenidos del servidor externo", $event->data);
    }
}
