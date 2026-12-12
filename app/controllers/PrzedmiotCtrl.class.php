<?php

namespace app\controllers;

use app\Pomocnik;
use core\App;
use core\Utils;

class PrzedmiotCtrl {

    public function action_przedmioty() {
        App::getSmarty()->assign('przedmioty', App::getDB()->select('przedmioty', ['id_przedmiotu', 'nazwa'], [
            'ORDER' => ['nazwa' => 'ASC'],
        ]));
        App::getSmarty()->display('Przedmioty.tpl');
    }

    public function action_przedmiotDodaj() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('przedmioty');
        }

        $nazwa = Pomocnik::tekst('nazwa', 'Nazwa', '/^\p{L}[\p{L} -]{1,59}$/u');

        if (!App::getMessages()->isError()) {
            if (App::getDB()->has('przedmioty', ['nazwa' => $nazwa])) {
                Utils::addErrorMessage('Taki przedmiot już istnieje.');
            } else {
                App::getDB()->insert('przedmioty', ['nazwa' => $nazwa]);
                Utils::addInfoMessage('Dodano przedmiot.');
            }
        }
        Pomocnik::przekieruj('przedmioty');
    }

    public function action_przedmiotUsun() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('przedmioty');
        }

        $id = Pomocnik::id(Pomocnik::pole($_POST, 'id_przedmiotu'));
        if ($id !== null) {
            // Pobranie jednego rekordu
            $przedmiot = App::getDB()->get('przedmioty', ['id_przedmiotu'], ['id_przedmiotu' => $id]);
            if (!$przedmiot) {
                Utils::addErrorMessage('Nie znaleziono przedmiotu.');
            } elseif (App::getDB()->has('oceny', ['id_przedmiotu' => $id])) {
                Utils::addErrorMessage('Nie można usunąć przedmiotu, z którego są wystawione oceny.');
            } else {
                App::getDB()->delete('przedmioty', ['id_przedmiotu' => $id]);
                Utils::addInfoMessage('Usunięto przedmiot.');
            }
        }
        Pomocnik::przekieruj('przedmioty');
    }
}
