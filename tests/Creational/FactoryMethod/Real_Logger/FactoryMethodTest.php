<?php

declare(strict_types = 1);

namespace MaxLZp\DesignPatterns\Tests\Creational\FactoryMethod\Real_Logger;

use MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger\DbLogger;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger\DbLoggerCreator;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger\FileLogger;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger\FileLoggerCreator;
use PHPUnit\Framework\TestCase;

class FactoryMethodTest extends TestCase
{
    public function testFileLoggerCreator(): void
    {
        $creator = new FileLoggerCreator('logs/test.log');
        $logger = $creator->createLogger();

        $this->assertInstanceOf(FileLogger::class, $logger);
        $this->expectOutputString(
            "File logger(logs/test.log): Test error\n",
        );
        $creator->write('Test error');
    }

    public function testDbLoggerCreator(): void
    {
        $creator = new DbLoggerCreator('mysql:host=127.0.0.1;dbname=test');
        $logger = $creator->createLogger();

        $this->assertInstanceOf(DbLogger::class, $logger);
        $this->expectOutputString(
            "DbLogger(mysql:host=127.0.0.1;dbname=test): DB error\n",
        );
        $creator->write('DB error');
    }
}
