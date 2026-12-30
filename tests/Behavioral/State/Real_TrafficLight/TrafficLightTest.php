<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Tests\Behavioral\State\Abstract;

use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\State\Green;
use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\State\Yellow;
use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\TrafficLight;
use PHPUnit\Framework\TestCase;

class TrafficLightTest extends TestCase
{
    public function testContextSwitchFromRedToYellow(): void
    {
        $this->expectOutputString('Switched to Yellow'.PHP_EOL);
        $trafficLight = new TrafficLight();

        $trafficLight->switch();

        $this->assertEquals($trafficLight->getColor(), 'Yellow');
    }

    public function testContextSwitchFromYellowToGreen(): void
    {
        $this->expectOutputString('Switched to Green'.PHP_EOL);
        $trafficLight = new TrafficLight();
        $trafficLight->setState(new Yellow($trafficLight));

        $trafficLight->switch();

        $this->assertEquals($trafficLight->getColor(), 'Green');
    }

    public function testContextSwitchFromGreenToRed(): void
    {
        $this->expectOutputString('Switched to Red'.PHP_EOL);
        $trafficLight = new TrafficLight();
        $trafficLight->setState(new Green($trafficLight));

        $trafficLight->switch();

        $this->assertEquals($trafficLight->getColor(), 'Red');
    }

}
