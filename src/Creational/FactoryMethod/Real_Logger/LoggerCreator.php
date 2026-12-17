<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger;

abstract class LoggerCreator
{
    abstract public function createLogger(): LoggerInterface;

    public function write(string $message): void
    {
        $this->createLogger()->write($message);
    }
}
