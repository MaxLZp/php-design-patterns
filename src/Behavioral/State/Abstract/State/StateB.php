<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Behavioral\State\Abstract\State;

use MaxLZp\DesignPatterns\Behavioral\State\Abstract\Context;
use MaxLZp\DesignPatterns\Behavioral\State\Abstract\StateInterface;

class StateB implements StateInterface
{
    public function __construct(
        private Context $context
    ) {
    }

    public function handle(): void
    {
        $this->context->setState($this->context->getStateA());
        echo __METHOD__.PHP_EOL;
    }
}

