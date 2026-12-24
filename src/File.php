<?php

class File{
    private string $name;
    private float $size;

    public function __construct(string $name , float $size)
    {
        $this->name = $name;
        $this->size = $size;
    }

    public function getSize(): float
    {
        return $this->size;
    }

    public static function getTotalSize(array $files) : float {
        $total = 0;

        foreach($files as $file){
            $total += $file->getSize();
        }
        return $total;
    }
}