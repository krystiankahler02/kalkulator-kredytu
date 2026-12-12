<?php

namespace app\controllers;

use app\Pomocnik;
use core\App;
use core\Utils;
use core\Validator;

class AdminCtrl {

    const ROLE = ['admin', 'nauczyciel', 'uczen'];

    public function action_uzytkownicy() {
        $db = App::getDB();

        // Konta wraz z przypisanym uczniem
        App::getSmarty()->assign('konta', $db->select('uzytkownicy', ['[>]uczniowie' => ['id_ucznia' => 'id_ucznia']], [
            'uzytkownicy.id_uzytkownika',
            'uzytkownicy.login',
            'uzytkownicy.rola',
            'uczniowie.id_ucznia',
            'uczniowie.imie',
            'uczniowie.nazwisko',
        ], ['ORDER' => ['uzytkownicy.rola' => 'ASC', 'uzytkownicy.login' => 'ASC']]));

        // Uczniowie bez konta
        App::getSmarty()->assign('uczniowieBezKonta', $db->select('uczniowie', ['[>]uzytkownicy' => ['id_ucznia' => 'id_ucznia']], [
            'uczniowie.id_ucznia',
            'uczniowie.imie',
            'uczniowie.nazwisko',
        ], [
            'uzytkownicy.id_uzytkownika' => null,
            'ORDER' => ['uczniowie.nazwisko' => 'ASC', 'uczniowie.imie' => 'ASC'],
        ]));

        App::getSmarty()->assign('role', self::ROLE);
        App::getSmarty()->display('Uzytkownicy.tpl');
    }

    public function action_uzytkownikDodaj() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('uzytkownicy');
        }

        $db = App::getDB();
        $login = Pomocnik::tekst('login', 'Login', '/^[a-z0-9_.]{3,30}$/');

        $v = new Validator();
        $haslo = $v->validate(Pomocnik::pole($_POST, 'haslo'), [
            'escape' => false,
            'required' => true,
            'required_message' => 'Podaj hasło.',
            'min_length' => 8,
            'max_length' => 100,
            'validator_message' => 'Hasło musi mieć od 8 do 100 znaków.',
        ]);

        $rola = Pomocnik::pole($_POST, 'rola');
        if (!in_array($rola, self::ROLE, true)) {
            Utils::addErrorMessage('Wybierz rolę z listy.');
        }

        // Konto ucznia musi wskazywać ucznia bez konta
        $idUcznia = null;
        if ($rola === 'uczen') {
            $idUcznia = Pomocnik::id(Pomocnik::pole($_POST, 'id_ucznia'), 'Dla roli uczen wybierz ucznia z listy.');
            if ($idUcznia !== null && !$db->has('uczniowie', ['id_ucznia' => $idUcznia])) {
                Utils::addErrorMessage('Wybrany uczeń nie istnieje.');
            } elseif ($idUcznia !== null && $db->has('uzytkownicy', ['id_ucznia' => $idUcznia])) {
                Utils::addErrorMessage('Ten uczeń ma już konto.');
            }
        }

        if ($login !== null && $db->has('uzytkownicy', ['login' => $login])) {
            Utils::addErrorMessage('Taki login już istnieje.');
        }

        if (!App::getMessages()->isError()) {
            $db->insert('uzytkownicy', [
                'login' => $login,
                'haslo_hash' => password_hash($haslo, PASSWORD_DEFAULT),
                'rola' => $rola,
                'id_ucznia' => $idUcznia,
            ]);
            Utils::addInfoMessage('Dodano konto.');
        }
        Pomocnik::przekieruj('uzytkownicy');
    }

    public function action_uzytkownikUsun() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('uzytkownicy');
        }

        $id = Pomocnik::id(Pomocnik::pole($_POST, 'id_uzytkownika'));
        if ($id !== null) {
            // Pobranie jednego rekordu
            $konto = App::getDB()->get('uzytkownicy', ['id_uzytkownika'], ['id_uzytkownika' => $id]);
            if (!$konto) {
                Utils::addErrorMessage('Nie znaleziono konta.');
            } elseif ($id === Pomocnik::uzytkownik()['id_uzytkownika']) {
                Utils::addErrorMessage('Nie można usunąć własnego konta.');
            } else {
                App::getDB()->delete('uzytkownicy', ['id_uzytkownika' => $id]);
                Utils::addInfoMessage('Usunięto konto.');
            }
        }
        Pomocnik::przekieruj('uzytkownicy');
    }
}
