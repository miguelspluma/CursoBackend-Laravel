<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:product-info  {id : d del producto}')]
#[Description('Consulta un producto en la base de datos')]
class ProductInfo extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //

        $id=$this->argument("id");
        
        $product=Product::find($id);

        $this->info("Nombre del producto $product->name");
        $this->info("Descripción del producto $product->description");
        $this->info("Precio del producto $product->price");
        
    }
}
