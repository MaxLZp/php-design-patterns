<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\State;

use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\State\Green;
use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\TrafficLight;
use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\TrafficLightState;

final class Yellow extends TrafficLightState
{
    public function __construct(
        private TrafficLight $trafficLight
    ) { 
        parent::__construct('Yellow');
    }

    public function switch(): void
    {
        $this->trafficLight->setState(new Green($this->trafficLight));
    }
}
