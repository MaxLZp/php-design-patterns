<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract;

use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductInterface;

class ProductACreator extends Creator
{
    public function create(): ProductInterface
    {
        return new ProductA();
    }
}
