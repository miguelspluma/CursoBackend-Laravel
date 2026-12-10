<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\HTTP\Response;
use Tymon\JWTAuth\Facades\JWTAuth;


uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(\Tymon\JWTAuth\Http\Middleware\Authenticate::class);
});


test('comprueba la paginación', function () {
    $user = User::factory()->create();
    $token = JWTAuth::fromUser($user);



    Product::factory()->count(15)->create();
    $response = $this->withHeader("Authorization", "Bearer $token")->getJson('/api/product?per_page=5&page=0');
    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            '*' => ['id', 'name', 'price', 'description', 'category_id']
        ]);

    //doble comprobación, para que siempre cuente un json de arreglo [1,2,3,4,5] y no un {"name":"Mike","status":"", "count":[1,2,3,4]} etc
    $data = $response->json();
    expect(count($data))->toBe(5);
});


test("Crear producto de manera correcta", function () {
    $category = Category::factory()->create();

    $productData = [
        'name' => "Producto A",
        "price" => 99,
        "description" => "Una desc",
        "category_id" => $category->id
    ];

    $response = $this->postJson(route("product.store"), $productData);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJson($productData);

    $this->assertDatabaseHas('product', $productData);
});


test("Validacion de datos al crear el producto", function () {
    $invalidProductData = [
        "name" => "",
        "price" => 'text',
        "descripcion" => str_repeat("M", 5000),
        "category_id" => 9348923894723
    ];
    $response = $this->postJson(route("product.store"), $invalidProductData);
    $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)->assertJsonValidationErrors(["name", "price", "description", "category_id"]);
});





//actualiza un producto correctamente
test("Actualizar un producto correctamente", function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create([
        "category_id" => $category->id
    ]);

    //otra categoria para actualizar con put
    $newCategory = Category::factory()->create();

    //otros datos para actualizar producto anterior (put)

    $data = [
        "name" => "Producto Actualizado correctamente",
        "price" => 111,
        "description" => "Una descripción",
        "category_id" => $newCategory->id
    ];

    //mandando petición putJson
    $response = $this->putJson(route("product.update", $product), $data);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJson([
            "message" => "Producto actualizado correctamente",
            "product" => [
                "id" => $product->id,
                "name" => "Producto Actualizado correctamente",
                "price" => 111,
                "description" => "Una descripción",
                "category_id" => $newCategory->id
            ],
        ]);

    $this->assertDatabaseHas("product", [
        "id" => $product->id,
        "name" => "Producto Actualizado correctamente",
        "price" => 111,
        "description" => "Una descripción",
        "category_id" => $newCategory->id
    ]);
});


test("Falla si no se envia Category_id", function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create(["category_id" => $category->id]);
    $data = [
        "name" => "Producto sin categoría",
        "price" => 120,
        "description" => "desc"
    ];

    $response = $this->putJson(route("product.update", $product), $data);
    $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(["category_id"]);
});


test("Falla si el category_id no existe en la base de datos", function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create(["category_id" => $category->id]);

    $data = [
        "name" => "Producto con categoría invalida",
        "price" => 122,
        "category_id" => 123133
    ];

    $response = $this->putJson(route("product.update", $product), $data);
    $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(["category_id"]);
});


test("Elimina un producto correctamente", function () {
    $product = Product::factory()->create();
    $response = $this->deleteJson(route("product.destroy", $product));
    $response->assertStatus(Response::HTTP_OK)
        ->assertJson(["message" => 'Eliminado correctamente']);

    $this->assertDatabaseMissing("product", ["id" => $product->id]);
});


test("Falla al eliminar un producto que no existe", function () {
    $response = $this->deleteJson(route("product.destroy", ["product" => 000000]));

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});
