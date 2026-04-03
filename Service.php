<?php

class Service {

    public function getResult(): Result {

        return new Result(bar: 1);
    }
}
