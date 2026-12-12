<?php

namespace app\controllers;

use app\Pomocnik;
use core\App;
use core\ParamUtils;
use core\RoleUtils;
use core\Utils;
use core\Validator;

class OcenaCtrl {

    const WARTOSCI = ['1.0', '1.5', '2.0', '2.5', '3.0', '3.5', '4.0', '4.5', '5.0', '5.5', '6.0'];

    public function action_oceny() {
        $warunek = ['ORDER' => ['oceny.data_wystawienia' => 'DESC', 'oceny.id_oceny' => 'DESC']];

        // Uczeń widzi tylko własne oceny
        if (RoleUtils::inRole('uczen')) {
            $warunek['oceny.id_ucznia'] = Pomocnik::uzytkownik()['id_ucznia'];
        }

        $oceny = App::getDB()->select('oceny', [
            '[>]uczniowie' => ['id_ucznia' => 'id_ucznia'],
            '[>]klasy' => ['uczniowie.id_klasy' => 'id_klasy'],
            '[>]przedmioty' => ['oceny.id_przedmiotu' => 'id_przedmiotu'],
        ], [
            'oceny.id_oceny',
            'oceny.wartosc',
            'oceny.data_wystawienia',
            'uczniowie.id_ucznia',
            'uczniowie.imie',
            'uczniowie.nazwisko',
            'klasy.nazwa(klasa)',
            'przedmioty.nazwa(przedmiot)',
        ], $warunek);

        App::getSmarty()->assign('oceny', $oceny);
        App::getSmarty()->display('Oceny.tpl');
    }

    public function action_ocena() {
        $ocena = $this->pobierzOcene(Pomocnik::id(ParamUtils::getFromCleanURL(1)));
        App::getSmarty()->assign('ocena', $ocena);
        App::getSmarty()->display('Ocena.tpl');
    }

    public function action_ocenaNowa() {
        $idUcznia = '';

        // Opcjonalnie wybrany uczeń z adresu
        $zAdresu = ParamUtils::getFromCleanURL(1);
        if ($zAdresu !== null && $zAdresu !== '') {
            $idUcznia = Pomocnik::id($zAdresu) ?? '';
        }

        $this->formularz([
            'id_oceny' => '',
            'id_ucznia' => $idUcznia,
            'id_przedmiotu' => '',
            'wartosc' => '',
            'data_wystawienia' => date('Y-m-d'),
        ]);
    }

    public function action_ocenaEdycja() {
        $ocena = $this->pobierzOcene(Pomocnik::id(ParamUtils::getFromCleanURL(1)));
        $this->formularz($ocena);
    }

    public function action_ocenaZapisz() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('oceny');
        }

        $db = App::getDB();
        $form = [
            'id_oceny' => Pomocnik::pole($_POST, 'id_oceny') ?? '',
            'id_ucznia' => Pomocnik::pole($_POST, 'id_ucznia') ?? '',
            'id_przedmiotu' => Pomocnik::pole($_POST, 'id_przedmiotu') ?? '',
            'wartosc' => Pomocnik::pole($_POST, 'wartosc') ?? '',
            'data_wystawienia' => Pomocnik::pole($_POST, 'data_wystawienia') ?? '',
        ];

        // Przy edycji ocena musi istnieć
        $idOceny = null;
        if ($form['id_oceny'] !== '') {
            $idOceny = Pomocnik::id($form['id_oceny']);
            if ($idOceny === null) {
                Pomocnik::przekieruj('oceny');
            }
            if (!$db->get('oceny', ['id_oceny'], ['id_oceny' => $idOceny])) {
                Utils::addErrorMessage('Nie znaleziono oceny.');
                Pomocnik::przekieruj('oceny');
            }
        }

        // Sprawdzenie ucznia i przedmiotu
        $idUcznia = Pomocnik::id($form['id_ucznia'], 'Wybierz ucznia z listy.');
        if ($idUcznia !== null && !$db->has('uczniowie', ['id_ucznia' => $idUcznia])) {
            Utils::addErrorMessage('Wybrany uczeń nie istnieje.');
        }
        $idPrzedmiotu = Pomocnik::id($form['id_przedmiotu'], 'Wybierz przedmiot z listy.');
        if ($idPrzedmiotu !== null && !$db->has('przedmioty', ['id_przedmiotu' => $idPrzedmiotu])) {
            Utils::addErrorMessage('Wybrany przedmiot nie istnieje.');
        }

        if (!in_array($form['wartosc'], self::WARTOSCI, true)) {
            Utils::addErrorMessage('Wybierz ocenę z listy.');
        }

        $data = $this->data($form['data_wystawienia']);

        if (App::getMessages()->isError()) {
            $this->formularz($form);
        }

        $dane = [
            'wartosc' => $form['wartosc'],
            'data_wystawienia' => $data,
            'id_ucznia' => $idUcznia,
            'id_przedmiotu' => $idPrzedmiotu,
        ];

        if ($idOceny === null) {
            $db->insert('oceny', $dane);
            Utils::addInfoMessage('Dodano ocenę.');
        } else {
            $db->update('oceny', $dane, ['id_oceny' => $idOceny]);
            Utils::addInfoMessage('Zapisano zmiany oceny.');
        }
        Pomocnik::przekieruj('uczen/' . $idUcznia);
    }

    public function action_ocenaUsun() {
        if (!Pomocnik::sprawdzFormularz()) {
            Pomocnik::przekieruj('oceny');
        }

        $id = Pomocnik::id(Pomocnik::pole($_POST, 'id_oceny'));
        if ($id === null) {
            Pomocnik::przekieruj('oceny');
        }

        // Pobranie jednego rekordu
        $ocena = App::getDB()->get('oceny', ['id_oceny', 'id_ucznia'], ['id_oceny' => $id]);
        if (!$ocena) {
            Utils::addErrorMessage('Nie znaleziono oceny.');
            Pomocnik::przekieruj('oceny');
        }

        App::getDB()->delete('oceny', ['id_oceny' => $ocena['id_oceny']]);
        Utils::addInfoMessage('Usunięto ocenę.');
        Pomocnik::przekieruj('uczen/' . $ocena['id_ucznia']);
    }

    // Jedna ocena po id z kontrolą dostępu
    private function pobierzOcene($id) {
        if ($id === null) {
            Pomocnik::blad(400);
        }

        $ocena = App::getDB()->get('oceny', [
            '[>]uczniowie' => ['id_ucznia' => 'id_ucznia'],
            '[>]klasy' => ['uczniowie.id_klasy' => 'id_klasy'],
            '[>]przedmioty' => ['oceny.id_przedmiotu' => 'id_przedmiotu'],
        ], [
            'oceny.id_oceny',
            'oceny.wartosc',
            'oceny.data_wystawienia',
            'oceny.id_ucznia',
            'oceny.id_przedmiotu',
            'uczniowie.imie',
            'uczniowie.nazwisko',
            'klasy.nazwa(klasa)',
            'przedmioty.nazwa(przedmiot)',
        ], ['oceny.id_oceny' => $id]);

        if (!$ocena) {
            Pomocnik::blad(404, 'Nie znaleziono oceny.');
        }

        // Uczeń nie może oglądać cudzych ocen
        if (RoleUtils::inRole('uczen') && Pomocnik::uzytkownik()['id_ucznia'] !== (int) $ocena['id_ucznia']) {
            Pomocnik::blad(403, 'Brak dostępu.');
        }
        return $ocena;
    }

    // Walidacja daty wystawienia
    private function data($tekst) {
        $v = new Validator();
        $data = $v->validate($tekst, [
            'escape' => false,
            'trim' => true,
            'required' => true,
            'required_message' => 'Podaj datę wystawienia.',
            'date_format' => 'Y-m-d',
            'validator_message' => 'Nieprawidłowa data.',
        ]);
        if (!$v->isLastOK()) {
            return null;
        }

        $data = $data->format('Y-m-d');
        if ($data !== trim($tekst) || $data < '2000-01-01') {
            Utils::addErrorMessage('Nieprawidłowa data.');
            return null;
        }
        if ($data > date('Y-m-d')) {
            Utils::addErrorMessage('Data nie może być z przyszłości.');
            return null;
        }
        return $data;
    }

    // Formularz dodawania i edycji
    private function formularz($ocena) {
        $db = App::getDB();
        App::getSmarty()->assign('ocena', $ocena);
        App::getSmarty()->assign('wartosci', self::WARTOSCI);
        App::getSmarty()->assign('uczniowie', $db->select('uczniowie', ['[>]klasy' => ['id_klasy' => 'id_klasy']], [
            'uczniowie.id_ucznia',
            'uczniowie.imie',
            'uczniowie.nazwisko',
            'klasy.nazwa(klasa)',
        ], ['ORDER' => ['uczniowie.nazwisko' => 'ASC', 'uczniowie.imie' => 'ASC']]));
        App::getSmarty()->assign('przedmioty', $db->select('przedmioty', ['id_przedmiotu', 'nazwa'], [
            'ORDER' => ['nazwa' => 'ASC'],
        ]));
        App::getSmarty()->display('OcenaForm.tpl');
        exit;
    }
}
