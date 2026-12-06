<?php

test('comprueba la paginación', function () {
    $response = $this->getJson('/api/product?per_page=5&page=0');

    $response->assertStatus(200)
    ->assertJsonCount(5);

    //doble comprobación, para que siempre cuente un json de arreglo [1,2,3,4,5] y no un {"name":"Mike","status":"", "count":[1,2,3,4]} etc
    $data=$response->json();
    expect(count($data))->toBe(5);
});
