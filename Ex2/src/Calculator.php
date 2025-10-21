<?php

class Calculator {
    public function add($a, $b) {
        return $a + $b;
    }

    public function subtract($a, $b) {
        return $a - $b;
    }

    public function multiply($a, $b) {
        return $a * $b;
    }

    public function divide($a, $b) {
        if ($b == 0) {
            throw new InvalidArgumentException("Cannot divide by zero");
        }
        return $a / $b;
    }

    public function sqrt($a) {
        if ($a < 0) {
            throw new InvalidArgumentException("Cannot take square root of negative number");
        }
        return sqrt($a);
    }

    public function square($a) {
        return $a * $a;
    }
}
