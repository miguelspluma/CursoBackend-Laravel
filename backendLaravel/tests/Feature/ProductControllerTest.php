<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\HTTP\Response;
uses(RefreshDatabase::class);

test('comprueba la paginación', function () {    
    Product::factory()->count(15)->create();
    $response = $this->getJson('/api/product?per_page=5&page=0');
    $response->assertStatus(Response::HTTP_OK)
    ->assertJsonStructure([
        '*'=>['id','name','price', 'description','category_id']
    ]);

    //doble comprobación, para que siempre cuente un json de arreglo [1,2,3,4,5] y no un {"name":"Mike","status":"", "count":[1,2,3,4]} etc
    $data=$response->json();
    expect(count($data))->toBe(5);
});


test("Crear producto de manera correcta", function(){
    $category=Category::factory()->create();

    $productData=[
        'name'=>"Producto A",
        "price"=>99,
        "description"=>"Una desc",
        "category_id"=>$category->id
    ];

    $response=$this->postJson(route("product.store"), $productData);

    $response->assertStatus(Response::HTTP_OK)
    ->assertJson($productData);

    $this->assertDatabaseHas('product', $productData);


});


test("Validacion de datos del formrequest", function(){
    
});