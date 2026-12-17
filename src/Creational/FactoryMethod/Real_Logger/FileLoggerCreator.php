<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger;

class FileLoggerCreator extends LoggerCreator
{
    public function __construct(private string $path) 
    {}

    public function createLogger(): LoggerInterface
    {
        return new FileLogger($this->path);
    }
}
