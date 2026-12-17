<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger;

class FileLogger implements LoggerInterface
{
    public function __construct(private string $path)
    { }

    public function write(string $message): void
    {
        echo "File logger(".$this->path."): ".$message."\n";
    }
}
