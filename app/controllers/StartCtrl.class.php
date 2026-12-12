<?php

namespace app\controllers;

use app\Pomocnik;
use core\App;

class StartCtrl {

    public function action_start() {
        $uzytkownik = Pomocnik::uzytkownik();
        $db = App::getDB();

        if ($uzytkownik['rola'] === 'uczen') {
            // Dane zalogowanego ucznia
            $uczen = $db->get('uczniowie', ['[>]klasy' => ['id_klasy' => 'id_klasy']], [
                'uczniowie.id_ucznia',
                'uczniowie.imie',
                'uczniowie.nazwisko',
                'klasy.nazwa(klasa)',
                'klasy.rok_szkolny',
            ], [
                'uczniowie.id_ucznia' => $uzytkownik['id_ucznia'],
            ]);
            if (!$uczen) {
                Pomocnik::blad(404, 'Nie znaleziono danych ucznia.');
            }
            App::getSmarty()->assign('uczen', $uczen);
        } else {
            // Ostatnio wystawione oceny
            $ostatnie = $db->select('oceny', [
                '[>]uczniowie' => ['id_ucznia' => 'id_ucznia'],
                '[>]przedmioty' => ['id_przedmiotu' => 'id_przedmiotu'],
            ], [
                'oceny.id_oceny',
                'oceny.wartosc',
                'oceny.data_wystawienia',
                'uczniowie.id_ucznia',
                'uczniowie.imie',
                'uczniowie.nazwisko',
                'przedmioty.nazwa(przedmiot)',
            ], [
                'ORDER' => ['oceny.data_wystawienia' => 'DESC', 'oceny.id_oceny' => 'DESC'],
                'LIMIT' => 5,
            ]);
            App::getSmarty()->assign('ostatnie', $ostatnie);
        }

        App::getSmarty()->display('Start.tpl');
    }
}
