<?php

use App\Business\Services\EncryptorService;

test('Prueba de encriptador, que encripte y sea distinto', function () {
    //definiendo la key que se carga en el contructor de la clase

    $key="Mikes";
    

    //encryptor
    $encryptor=new EncryptorService($key);

    $originalString="Soy original";

    $encryptedString=$encryptor->encrypt($originalString);
    //Soy Original no debe ser igual a Soy original Encriptado ya que Soy Original debería ser e123i3-12351-ryermfo-1 etc
    expect($encryptedString)->not->toBe($originalString);


    //test desencriptado
    $decryptString=$encryptor->decrypt($encryptedString);


    expect($decryptString)->toBe($originalString);




});
