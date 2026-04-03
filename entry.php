<?php

require('helpers.php');
require('Result.php');
require('Service.php');

$instance = doesNotWork(Service::class);
$result = $instance->getResult();
echo $result->non_existing;

/**
 * @template T
 * @param class-string<T> $className
 *
 * @return T
 */
function doesWork(string $className) {
    return new $className;
}

$instance = doesWork(Service::class);
$result = $instance->getResult();

echo $result->non_existing;
