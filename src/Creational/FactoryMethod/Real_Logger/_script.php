<?php

use MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger\DbLoggerCreator;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger\FileLoggerCreator;
use MaxLZp\DesignPatterns\Creational\FactoryMethod\Real_Logger\LoggerCreator;

require './src/bootstrap.php';

function performAction(LoggerCreator $loggerCreator) {
    echo "Running some action\n";
    $loggerCreator->write("log message");
    echo "Finishing the action\n";
}

performAction(new DbLoggerCreator('sqlite://...'));
performAction(new FileLoggerCreator('/var/logs/error_log'));