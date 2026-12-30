<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\State;

use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\State\Yellow;
use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\TrafficLight;
use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\TrafficLightState;

final class Red extends TrafficLightState
{
    public function __construct(
        private TrafficLight $trafficLight
    ) { 
        parent::__construct('Red');
    }

    public function switch(): void
    {
        $this->trafficLight->setState(new Yellow($this->trafficLight));
    }
}
