<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Behavioral\State\Real_TrafficLight;

abstract class TrafficLightState
{
    abstract public function switch(): void;

    public function __construct(private string $color)
    { }
    
    public function getColor(): string
    {
        return $this->color;
    }
}
