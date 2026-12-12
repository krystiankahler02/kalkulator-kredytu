<?php

namespace app\controllers;

use app\Pomocnik;
use core\App;
use core\ParamUtils;
use core\RoleUtils;
use core\Utils;
use core\Validator;

class UczenCtrl {

    const WZOR_NAZWY = '/^\p{L}[\p{L} \'-]{1,49}$/u';
    const NA_STRONIE = 10;

    public function action_uczniowie() {
        // Walidacja wyszukiwanej frazy
        $v = new Validator();
        $szukaj = $v->validate(Pomocnik::pole($_GET, 'szukaj'), [
            'escape' => false,
            'trim' => true,
            'regexp' => '/^[\p{L} -]{1,50}$/u',
            'validator_message' => 'Wpisz imię lub nazwisko (same litery, do 50 znaków).',
        ]);
        $szukajOk = $v->isLastOK();

        // Numer strony z GET
        $strona = $v->validate(Pomocnik::pole($_GET, 'strona'), [
            'escape' => false,
            'int' => true,
            'min' => 1,
            'max' => 100000,
            'validator_message' => 'Nieprawidłowy numer strony.',
        ]);
        if (!$v->isLastOK() || $strona === null || $strona === '') {
            $strona = 1;
        }

        $warunek = [];
        $uczniowie = [];
        $liczbaStron = 1;

        if ($szukajOk) {
            if ($szukaj !== null && $szukaj !== '') {
                // Każde słowo musi pasować do imienia lub nazwiska
                foreach (preg_split('/[\s-]+/u', $szukaj, -1, PREG_SPLIT_NO_EMPTY) as $i => $slowo) {
                    $warunek['AND']['OR #' . $i] = [
                        'uczniowie.imie[~]' => $slowo,
                        'uczniowie.nazwisko[~]' => $slowo,
                    ];
                }
            }

            // Stronicowanie po NA_STRONIE uczniów
            $liczba = App::getDB()->count('uczniowie', $warunek);
            $liczbaStron = max(1, (int) ceil($liczba / self::NA_STRONIE));
            $strona = min($strona, $liczbaStron);

            $warunek['ORDER'] = ['uczniowie.nazwisko' => 'ASC', 'uczniowie.imie' => 'ASC', 'uczniowie.id_ucznia' => 'ASC'];
            $warunek['LIMIT'] = [($strona - 1) * self::NA_STRONIE, self::NA_STRONIE];
            $uczniowie = App::getDB()->select('uczniowie', ['[>]klasy' => ['id_klasy' => 'id_klasy']], [
                'uczniowie.id_ucznia',
                'uczniowie.imie',
                'uczniowie.nazwisko',
                'klasy.nazwa(klasa)',
            ], $warunek);
        }

        App::getSmarty()->assign('szukaj', is_string($szukaj) ? $szukaj : '');
        App::getSmarty()->assign('uczniowie', $uczniowie);
        App::getSmarty()->assign('strona', $strona);
        App::getSmarty()->assign('liczbaStron', $liczbaStron);
        App::getSmarty()->assign('klasy', $this->klasy());
        App::getSmarty()->display('Uczniowie.tpl');
    }

    public function action_uczen() {
        $id = Pomocnik::id(ParamUtils::getFromCleanURL(1));
        if ($id === null) {
            Pomocnik::blad(400);
        }

        // Uczeń widzi tylko swoje dane
        if (RoleUtils::inRole('uczen') && Pomocnik::uzytkownik()['id_ucznia'] !== $id) {
            Pomocnik::blad(403, 'Brak dostępu.');
        }

        $db = App::getDB();
        $uczen = $db->get('uczniowie', ['[>]klasy' => ['id_klasy' => 'id_klasy']], [
            'uczniowie.id_ucznia',
            'uczniowie.imie',
            'uczniowie.nazwisko',
            'klasy.nazwa(klasa)',
            'klasy.rok_szkolny',
        ], ['uczniowie.id_ucznia' => $id]);

        if (!$uczen) {
            Pomocnik::blad(404, 'Nie znaleziono ucznia.');
        }

        $oceny = $db->select('oceny', ['[>]przedmioty' => ['id_przedmiotu' => 'id_przedmiotu']], [
            'oceny.id_oceny',
            'oceny.wartosc',
            'oceny.data_wystawienia',
            'przedmioty.nazwa(przedmiot)',
        ], [
            'oceny.id_ucznia' => $id,
            'ORDER' => ['przedmioty.nazwa' => 'ASC', 'oceny.data_wystawienia' => 'ASC'],
        ]);

        App::getSmarty()->assign('uczen', $uczen);
        App::getSmarty()->assign('oceny', $oceny);
        App::getSmarty()->display('Uczen.tpl');
    }

    public function action_uczenDodaj() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('uczniowie');
        }

        $imie = Pomocnik::tekst('imie', 'Imię', self::WZOR_NAZWY);
        $nazwisko = Pomocnik::tekst('nazwisko', 'Nazwisko', self::WZOR_NAZWY);
        $idKlasy = Pomocnik::id(Pomocnik::pole($_POST, 'id_klasy'), 'Wybierz klasę z listy.');

        // Sprawdzenie klasy
        if ($idKlasy !== null && !App::getDB()->has('klasy', ['id_klasy' => $idKlasy])) {
            Utils::addErrorMessage('Wybrana klasa nie istnieje.');
        }

        if (!App::getMessages()->isError()) {
            App::getDB()->insert('uczniowie', [
                'imie' => $imie,
                'nazwisko' => $nazwisko,
                'id_klasy' => $idKlasy,
            ]);
            Utils::addInfoMessage('Dodano ucznia.');
        }
        Pomocnik::przekieruj('uczniowie');
    }

    public function action_uczenUsun() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('uczniowie');
        }

        $id = Pomocnik::id(Pomocnik::pole($_POST, 'id_ucznia'));
        if ($id !== null) {
            // Pobranie jednego rekordu
            $uczen = App::getDB()->get('uczniowie', ['id_ucznia'], ['id_ucznia' => $id]);
            if (!$uczen) {
                Utils::addErrorMessage('Nie znaleziono ucznia.');
            } else {
                // Oceny i konto ucznia usuwa baza (ON DELETE CASCADE)
                App::getDB()->delete('uczniowie', ['id_ucznia' => $uczen['id_ucznia']]);
                Utils::addInfoMessage('Usunięto ucznia.');
            }
        }
        Pomocnik::przekieruj('uczniowie');
    }

    // Lista klas do formularza
    private function klasy() {
        return App::getDB()->select('klasy', ['id_klasy', 'nazwa', 'rok_szkolny'], [
            'ORDER' => ['rok_szkolny' => 'DESC', 'nazwa' => 'ASC'],
        ]);
    }
}
