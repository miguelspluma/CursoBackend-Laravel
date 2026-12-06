<?php

use App\Business\Entities\Taxes;
use App\Business\Services\ProductService;

test('Calcula el impuesto del IVA', function () {

    $price=100;
    $service=new ProductService();

    $result = $service->calculateIva($price);


    expect($result)->toBe($price * (1 + Taxes::IVA));
});
