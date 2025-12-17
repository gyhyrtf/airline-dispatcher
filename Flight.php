<?php

class Flight
{
    private string $flightNumber;
    private ?Crew $crew = null;

    public function __construct(string $flightNumber)
    {
        $this->flightNumber = $flightNumber;
        echo "Создаётся рейс {$flightNumber}\n";
    }

    public function assignCrew(Crew $crew): void
    {
        echo "Назначаем бригаду на рейс {$this->flightNumber}\n";
        $this->crew = $crew;
    }

    public function getCrew(): ?Crew
    {
        return $this->crew;
    }

    public function getFlightNumber(): string
    {
        return $this->flightNumber;
    }
}
