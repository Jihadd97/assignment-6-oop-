<?php

class LibraryItem
{
    protected int $id;
    protected string $title;
    protected int $year;

    public function __construct(int $id, string $title, int $year)
    {
        $this->id = $id;
        $this->title = $title;
        $this->year = $year;
    }

    public function getInfo(): string
    {
        return "ID : " . $this->id .
            " | Book Title : " . $this->title .
            " | Year : " . $this->year;
    }
}
