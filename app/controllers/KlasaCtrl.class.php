<?php

namespace app\controllers;

use app\Pomocnik;
use core\App;
use core\Utils;

class KlasaCtrl {

    public function action_klasy() {
        App::getSmarty()->assign('klasy', App::getDB()->select('klasy', ['id_klasy', 'nazwa', 'rok_szkolny'], [
            'ORDER' => ['rok_szkolny' => 'DESC', 'nazwa' => 'ASC'],
        ]));
        App::getSmarty()->display('Klasy.tpl');
    }

    public function action_klasaDodaj() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('klasy');
        }

        $nazwa = Pomocnik::tekst('nazwa', 'Nazwa', '/^[0-9][\p{L}0-9]{0,9}$/u');
        $rok = Pomocnik::tekst('rok_szkolny', 'Rok szkolny', '/^(20[0-9]{2})\/(20[0-9]{2})$/');

        // Rok szkolny w postaci 2026/2027
        if ($rok !== null && (int) substr($rok, 5, 4) !== (int) substr($rok, 0, 4) + 1) {
            Utils::addErrorMessage('Rok szkolny podaj w postaci np. 2026/2027.');
        }

        if (!App::getMessages()->isError()) {
            if (App::getDB()->has('klasy', ['nazwa' => $nazwa, 'rok_szkolny' => $rok])) {
                Utils::addErrorMessage('Taka klasa już istnieje.');
            } else {
                App::getDB()->insert('klasy', ['nazwa' => $nazwa, 'rok_szkolny' => $rok]);
                Utils::addInfoMessage('Dodano klasę.');
            }
        }
        Pomocnik::przekieruj('klasy');
    }

    public function action_klasaUsun() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('klasy');
        }

        $id = Pomocnik::id(Pomocnik::pole($_POST, 'id_klasy'));
        if ($id !== null) {
            // Pobranie jednego rekordu
            $klasa = App::getDB()->get('klasy', ['id_klasy'], ['id_klasy' => $id]);
            if (!$klasa) {
                Utils::addErrorMessage('Nie znaleziono klasy.');
            } elseif (App::getDB()->has('uczniowie', ['id_klasy' => $id])) {
                Utils::addErrorMessage('Nie można usunąć klasy, do której są przypisani uczniowie.');
            } else {
                App::getDB()->delete('klasy', ['id_klasy' => $id]);
                Utils::addInfoMessage('Usunięto klasę.');
            }
        }
        Pomocnik::przekieruj('klasy');
    }
}
