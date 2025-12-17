<?php

require_once 'Console.php';
require_once 'CrewMember.php';
require_once 'Crew.php';
require_once 'Flight.php';
require_once 'Dispatcher.php';
require_once 'Administrator.php';

$console = new Console();
$admin = new Administrator();
$dispatcher = new Dispatcher();

while (true) {
    $console->write("\n====== МЕНЮ ======\n");
    $console->write("1. Показать список рейсов\n");
    $console->write("2. Добавить рейс\n");
    $console->write("3. Изменить данные рейса\n");
    $console->write("0. Выход\n");

    $choice = $console->prompt("Выберите пункт: ");

    switch ($choice) {

        case '1':
            $flights = $admin->listFlights();

            if (empty($flights)) {
                $console->write("Рейсов нет\n");
                $console->pause();
                break;
            }

            foreach ($flights as $i => $flight) {
                $console->write("\n[" . ($i + 1) . "] Рейс " . $flight->getFlightNumber() . "\n");

                $crew = $flight->getCrew();
                if ($crew) {
                    foreach ($crew->listMembers() as $m) {
                        $console->write("  - " . $m->getInfo() . "\n");
                    }
                } else {
                    $console->write("  Экипаж не назначен\n");
                }
            }

            $console->pause();
            break;

        case '2':
            $number = $console->prompt("Введите номер рейса: ");
            $flight = new Flight($number);
            $admin->addFlight($flight);

            $console->write("\nВведите состав экипажа:\n");

            $crew = $dispatcher->createCrew([
                new Pilot($console->prompt("Пилот: ")),
                new Navigator($console->prompt("Штурман: ")),
                new RadioOperator($console->prompt("Радист: ")),
                new Stewardess($console->prompt("Стюардесса: ")),
            ]);

            $dispatcher->assignCrewToFlight($crew, $flight);

            $console->pause();
            break;

        case '3':
            $flights = $admin->listFlights();

            if (empty($flights)) {
                $console->write("Нет рейсов для редактирования\n");
                $console->pause();
                break;
            }

            foreach ($flights as $i => $flight) {
                $console->write("[" . ($i + 1) . "] " . $flight->getFlightNumber() . "\n");
            }

            $index = (int)$console->prompt("Выберите номер рейса: ") - 1;

            if (!isset($flights[$index])) {
                $console->write("Неверный выбор\n");
                $console->pause();
                break;
            }

            $flight = $flights[$index];
            $crew = $flight->getCrew();

            if (!$crew) {
                $console->write("У рейса нет экипажа\n");
                $console->pause();
                break;
            }

            foreach ($crew->listMembers() as $i => $member) {
                $console->write("[" . ($i + 1) . "] " . $member->getInfo() . "\n");
            }

            $memberIndex = (int)$console->prompt("Выберите номер члена экипажа: ") - 1;

            $roles = [
                0 => Pilot::class,
                1 => Navigator::class,
                2 => RadioOperator::class,
                3 => Stewardess::class,
            ];

            if (!isset($roles[$memberIndex])) {
                $console->write("Неверный выбор\n");
                $console->pause();
                break;
            }

            $newName = $console->prompt("Введите новое имя: ");
            $class = $roles[$memberIndex];

            $crew->replaceMember($memberIndex, new $class($newName));

            $console->write("Данные обновлены\n");
            $console->pause();
            break;

        case '0':
            $console->write("Выход...\n");
            exit;

        default:
            $console->write("Неизвестная команда\n");
    }
}
