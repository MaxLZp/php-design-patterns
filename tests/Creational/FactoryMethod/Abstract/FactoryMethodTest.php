<?php

declare(strict_types = 1);

namespace MaxLZp\DesignPatterns\Tests\Creational\FactoryMethod\Abstract;

use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductACreator;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductBCreator;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductA;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductB;
use PHPUnit\Framework\TestCase;

class FactoryMethodTest extends TestCase
{
    public function testProductACreator(): void
    {
        $creator = new ProductACreator();
        $product = $creator->create();
        $this->assertInstanceOf(ProductA::class, $product);
        $this->assertSame('MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductA', $product->getTitle());
        $this->assertSame(
            'Product\'s title is '.'MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductA',
            $creator->someAction()
        );
    }

    public function testProductBCreator(): void
    {
        $creator = new ProductBCreator();
        $product = $creator->create();
        $this->assertInstanceOf(ProductB::class, $product);
        $this->assertSame('MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductB', $product->getTitle());
        $this->assertSame(
            'Product\'s title is '.'MaxLZp\DesignPatterns\Creational\FactoryMethod\Abstract\ProductB',
            $creator->someAction()
        );
    }
}
