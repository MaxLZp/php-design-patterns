<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger;

class DbLoggerCreator extends LoggerCreator
{
    public function __construct(private string $dsn)
    {}

    public function createLogger(): LoggerInterface
    {
        return new DbLogger($this->dsn);
    }
}
