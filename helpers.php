<?php

/**
 * @template T
 * @param class-string<T> $className
 *
 * @return T
 */
function doesNotWork(string $className) {


    return new $className;
}
