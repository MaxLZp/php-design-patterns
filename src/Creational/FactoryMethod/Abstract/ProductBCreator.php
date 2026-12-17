<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract;

use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\Creator;

class ProductBCreator extends Creator
{
    public function create(): ProductInterface
    {
        return new ProductB();
    }
}
