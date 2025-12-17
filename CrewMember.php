<?php

class CrewMember
{
    protected string $name;
    protected string $role;

    public function __construct(string $name, string $role)
    {
        echo "Создаётся член экипажа: $role $name\n";

        $this->name = $name;
        $this->role = $role;
    }

    public function __destruct()
    {
        echo "Деструктор: удаляется {$this->role} {$this->name}\n";
    }

    public function getInfo(): string
    {
        return $this->role . ": " . $this->name;
    }
}

class Pilot extends CrewMember
{
    public function __construct(string $name)
    {
        echo "Конструктор Pilot\n";
        parent::__construct($name, "Пилот");
    }
}

class Navigator extends CrewMember
{
    public function __construct(string $name)
    {
        echo "Конструктор Navigator\n";
        parent::__construct($name, "Штурман");
    }
}

class RadioOperator extends CrewMember
{
    public function __construct(string $name)
    {
        echo "Конструктор RadioOperator\n";
        parent::__construct($name, "Радист");
    }
}

class Stewardess extends CrewMember
{
    public function __construct(string $name)
    {
        echo "Конструктор Stewardess\n";
        parent::__construct($name, "Стюардесса");
    }
}
