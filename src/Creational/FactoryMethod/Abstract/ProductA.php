<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract;

class ProductA implements ProductInterface
{
    public function getTitle(): string
    {
        return __CLASS__;   
    }
}
