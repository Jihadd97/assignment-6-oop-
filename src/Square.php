<?php

require_once 'Resizable.php';

class Square
{
    private float $side;
    public function __construct(float $side)
    {
        if ($side <= 0) {
            throw new InvalidArgumentException("Side must be greater than 0");
        }

        $this->side = $side;
    }

    public function resize(float $factor)
    {
        if ($factor <= 0) {
             throw new InvalidArgumentException("Factor must be greater than 0");
            
        }

        $this->side *= $factor;
    }

    public function getSide(): float
    {
        return $this->side;
    }
    public function getArea(): float
    {
        return $this->side * $this->side;
    }
};
