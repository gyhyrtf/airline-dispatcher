<?php

class Administrator
{
    private array $flights = [];

    public function __construct()
    {
        echo "Создан Администратор\n";
    }

    public function addFlight(Flight $flight): void
    {
        echo "Администратор добавляет рейс: " . $flight->getFlightNumber() . "\n";
        $this->flights[] = $flight;
    }

    /**
     * @return list<Flight>
     */
    public function listFlights(): array
    {
        return $this->flights;
    }
}
