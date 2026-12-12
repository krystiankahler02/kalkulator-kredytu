<?php

namespace app\controllers;

use app\Pomocnik;
use core\App;
use core\RoleUtils;
use core\Utils;
use core\Validator;

class LoginCtrl {

    public function action_login() {
        if (Pomocnik::uzytkownik() !== null) {
            App::getRouter()->redirectTo('start');
        }

        $login = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Walidacja danych logowania
            $v = new Validator();
            $login = $v->validate(Pomocnik::pole($_POST, 'login'), [
                'escape' => false,
                'trim' => true,
                'required' => true,
                'required_message' => 'Podaj login.',
                'max_length' => 30,
                'validator_message' => 'Niepoprawny login lub hasło.',
            ]);
            $haslo = $v->validate(Pomocnik::pole($_POST, 'haslo'), [
                'escape' => false,
                'required' => true,
                'required_message' => 'Podaj hasło.',
                'max_length' => 100,
                'validator_message' => 'Niepoprawny login lub hasło.',
            ]);

            if (!App::getMessages()->isError()) {
                // Pobranie konta
                $konto = App::getDB()->get('uzytkownicy', ['id_uzytkownika', 'login', 'haslo_hash', 'rola', 'id_ucznia'], [
                    'login' => $login,
                ]);

                if ($konto && password_verify($haslo, $konto['haslo_hash']) && $this->kontoPoprawne($konto)) {
                    session_regenerate_id(true);
                    unset($_SESSION['csrf']);
                    RoleUtils::addRole($konto['rola']);
                    $_SESSION['uzytkownik'] = [
                        'id_uzytkownika' => (int) $konto['id_uzytkownika'],
                        'login' => $konto['login'],
                        'rola' => $konto['rola'],
                        'id_ucznia' => $konto['id_ucznia'] === null ? null : (int) $konto['id_ucznia'],
                    ];
                    App::getRouter()->redirectTo('start');
                }

                Utils::addErrorMessage('Niepoprawny login lub hasło.');
            }
        }

        App::getSmarty()->assign('login', is_string($login) ? $login : '');
        App::getSmarty()->display('Login.tpl');
    }

    public function action_logout() {
        $_SESSION = [];
        session_destroy();
        App::getRouter()->redirectTo('login');
    }

    public function action_brakDostepu() {
        // Niezalogowany trafia do logowania
        if (Pomocnik::uzytkownik() === null) {
            App::getRouter()->redirectTo('login');
        }
        Pomocnik::blad(403, 'Brak dostępu.');
    }

    // Sprawdzenie roli zapisanej w bazie
    private function kontoPoprawne($konto) {
        if ($konto['rola'] === 'uczen') {
            return $konto['id_ucznia'] !== null;
        }
        return in_array($konto['rola'], ['admin', 'nauczyciel'], true);
    }
}
