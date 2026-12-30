<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Behavioral\State\Abstract;

use MaxLZp\DesignPatterns\Behavioral\State\Abstract\State\StateA;
use MaxLZp\DesignPatterns\Behavioral\State\Abstract\State\StateB;

final class Context
{
    private StateA $stateA;
    private StateB $stateB;
    private StateInterface $state;

    public function __construct()
    {
        $this->stateA = new StateA($this);
        $this->stateB = new StateB($this);
        $this->setState($this->getStateA());
    }

    public function handle(): void
    {
        $this->state->handle();
    }

    public function setState(StateInterface $state): void
    {
        $this->state = $state;
    }

    public function getStateA(): StateInterface
    {
        return $this->stateA;
    }

    public function getStateB(): StateInterface
    {
        return $this->stateB;
    }
}
