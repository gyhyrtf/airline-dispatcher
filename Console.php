<?php

class Console
{
    public function write(string $text): void
    {
        echo $text;
    }

    public function read(): string
    {
        return trim(fgets(STDIN));
    }

    public function prompt(string $text): string
    {
        $this->write($text);
        return $this->read();
    }

    public function pause(): void
    {
        $this->write("\nНажмите Enter для возврата в меню...");
        fgets(STDIN);
    }
}
