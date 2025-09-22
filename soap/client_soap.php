<?php
$client = new SoapClient(null, array(
    'location' => "http://localhost/soap/soap.php",
    'uri'      => "http://localhost/soap/soap.php",
    'trace'    => 1
));

try {
    // Crear un producto
    echo $client->createProduct("Producto 1", "Descripción del producto 1", 19.99);
    echo "\n";

    // Obtener productos
    print_r($client->getProducts());
    echo "\n";

    // Actualizar un producto
    echo $client->updateProduct(1, "Producto 1 Actualizado", "Descripción actualizada", 29.99);
    echo "\n";

    // Eliminar un producto
    echo $client->deleteProduct(1);
    echo "\n";

} catch (SoapFault $e) {
    echo "Error: " . $e->getMessage();
}
?>