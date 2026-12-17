<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger;

class DbLogger implements LoggerInterface
{
    public function __construct(private string $dsn)
    { }

    public function write(string $message): void
    {
        echo "DbLogger(".$this->dsn."): ".$message."\n";
    }
}
