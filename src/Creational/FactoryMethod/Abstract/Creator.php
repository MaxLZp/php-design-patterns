<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract;

use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductInterface;

abstract class Creator
{
    abstract public function create(): ProductInterface;

    public function someAction(): string
    {
        $product = $this->create();
        return 'Product\'s title is '.$product->getTitle();
    }
}
