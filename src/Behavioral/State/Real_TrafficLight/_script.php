<?php

use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\TrafficLight;

require 'src/bootstrap.php';

$trafficLight = new TrafficLight();

echo $trafficLight->getColor().PHP_EOL;
$trafficLight->switch();
echo $trafficLight->getColor().PHP_EOL;
$trafficLight->switch();
echo $trafficLight->getColor().PHP_EOL;
$trafficLight->switch();
echo $trafficLight->getColor().PHP_EOL;
$trafficLight->switch();