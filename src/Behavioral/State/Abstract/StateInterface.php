<?php

declare(strict_types=1);

namespace MaxLZp\DesignPatterns\Behavioral\State\Abstract;

interface StateInterface
{
    public function handle(): void;
}
