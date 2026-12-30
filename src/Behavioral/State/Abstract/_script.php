<?php

use MaxLZp\DesignPatterns\Behavioral\State\Abstract\Context;

require 'src/bootstrap.php';

$context = new Context();
$context->handle();
$context->handle();
$context->handle();