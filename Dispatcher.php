<?php

class Dispatcher
{
    public function __construct()
    {
        echo "Создан Диспетчер\n";
    }

    public function createCrew(array $members): Crew
    {
        echo "\nДиспетчер формирует бригаду...\n";

        $crew = new Crew();

        foreach ($members as $m) {
            $crew->addMember($m);
        }

        echo "Бригада сформирована\n";
        return $crew;
    }

    public function assignCrewToFlight(Crew $crew, Flight $flight): void
    {
        echo "\nДиспетчер назначает бригаду на рейс\n";
        $flight->assignCrew($crew);
    }
}
