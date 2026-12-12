<?php

namespace app;

use core\App;
use core\SessionUtils;
use core\Utils;
use core\Validator;

class Pomocnik {

    // Dane zalogowanego użytkownika
    public static function uzytkownik() {
        return $_SESSION['uzytkownik'] ?? null;
    }

    // Token CSRF dla formularzy
    public static function token() {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    // Formularz musi przyjść metodą POST z poprawnym tokenem
    public static function sprawdzFormularz() {
        $token = $_POST['csrf'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($token) || !hash_equals(self::token(), $token)) {
            Utils::addErrorMessage('Nieprawidłowe wysłanie formularza. Spróbuj ponownie.');
            return false;
        }
        return true;
    }

    // Pojedyncza wartość tekstowa z GET lub POST
    public static function pole($tablica, $nazwa) {
        return isset($tablica[$nazwa]) && is_string($tablica[$nazwa]) ? $tablica[$nazwa] : null;
    }

    // Identyfikator musi być dodatnią liczbą całkowitą
    public static function id($wartosc, $komunikat = null) {
        if (!is_string($wartosc) && !is_int($wartosc)) {
            $wartosc = null;
        }
        $v = new Validator();
        $id = $v->validate($wartosc, [
            'escape' => false,
            'required' => true,
            'required_message' => $komunikat ?? 'Brak identyfikatora.',
            'int' => true,
            'min' => 1,
            'max' => 2147483647,
            'validator_message' => $komunikat ?? 'Nieprawidłowy identyfikator.',
        ]);
        return $v->isLastOK() ? $id : null;
    }

    // Tekst z formularza po walidacji
    public static function tekst($nazwa, $etykieta, $wzor) {
        $v = new Validator();
        $wynik = $v->validate(self::pole($_POST, $nazwa), [
            'escape' => false,
            'trim' => true,
            'required' => true,
            'required_message' => 'Pole „' . $etykieta . '” jest wymagane.',
            'regexp' => $wzor,
            'validator_message' => 'Pole „' . $etykieta . '” ma nieprawidłową wartość.',
        ]);
        return $v->isLastOK() ? $wynik : null;
    }

    // Przekierowanie z zachowaniem komunikatów
    public static function przekieruj($akcja) {
        SessionUtils::storeMessages();
        App::getRouter()->redirectTo($akcja);
    }

    // Prosta strona błędu
    public static function blad($kod, $tekst = null) {
        if ($tekst !== null) {
            Utils::addErrorMessage($tekst);
        }
        http_response_code($kod);
        App::getSmarty()->display('Blad.tpl');
        exit;
    }
}
