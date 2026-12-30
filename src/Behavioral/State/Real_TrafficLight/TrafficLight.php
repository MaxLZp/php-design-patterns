<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight;


use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\State\Red;
use MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight\TrafficLightState;

final class TrafficLight
{
    private TrafficLightState $state;

    public function __construct()
    {
        $this->setState(new Red($this));
    }

    public function switch(): void
    {
        $this->state->switch();
        echo 'Switched to '.$this->state->getColor().PHP_EOL;
    }

    public function setState(TrafficLightState $state): void
    {
        $this->state = $state;
    }
    
    public function getColor(): string
    {
        return $this->state->getColor();
    }
}
