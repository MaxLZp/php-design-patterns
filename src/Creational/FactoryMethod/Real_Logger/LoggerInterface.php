<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger;

interface LoggerInterface
{
    public function write(string $message): void;
}
