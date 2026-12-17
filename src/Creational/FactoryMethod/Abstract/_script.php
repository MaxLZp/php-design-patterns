<?php

require './src/bootstrap.php';

use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\Creator;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductACreator;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductBCreator;

function clientCode(Creator $creator) {
    echo $creator->someAction();
}

echo "ProductA\n";
clientCode(new ProductACreator());
echo "\n";

echo "ProductB\n";
clientCode(new ProductBCreator());
echo "\n";