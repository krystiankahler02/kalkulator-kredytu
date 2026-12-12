<?php

use core\App;
use core\Utils;

App::getRouter()->setDefaultRoute('start');
App::getRouter()->setLoginRoute('brakDostepu');

$wszyscy = ['admin', 'nauczyciel', 'uczen'];
$kadra = ['admin', 'nauczyciel'];
$admin = ['admin'];

// Logowanie
Utils::addRoute('login', 'LoginCtrl');
Utils::addRoute('logout', 'LoginCtrl', $wszyscy);
Utils::addRoute('brakDostepu', 'LoginCtrl');

// Strona główna
Utils::addRoute('start', 'StartCtrl', $wszyscy);

// Uczniowie
Utils::addRoute('uczniowie', 'UczenCtrl', $kadra);
Utils::addRoute('uczen', 'UczenCtrl', $wszyscy);
Utils::addRoute('uczenDodaj', 'UczenCtrl', $admin);
Utils::addRoute('uczenUsun', 'UczenCtrl', $admin);

// Oceny
Utils::addRoute('oceny', 'OcenaCtrl', $wszyscy);
Utils::addRoute('ocena', 'OcenaCtrl', $wszyscy);
Utils::addRoute('ocenaNowa', 'OcenaCtrl', $kadra);
Utils::addRoute('ocenaEdycja', 'OcenaCtrl', $kadra);
Utils::addRoute('ocenaZapisz', 'OcenaCtrl', $kadra);
Utils::addRoute('ocenaUsun', 'OcenaCtrl', $kadra);

// Klasy i przedmioty
Utils::addRoute('klasy', 'KlasaCtrl', $kadra);
Utils::addRoute('klasaDodaj', 'KlasaCtrl', $admin);
Utils::addRoute('klasaUsun', 'KlasaCtrl', $admin);
Utils::addRoute('przedmioty', 'PrzedmiotCtrl', $kadra);
Utils::addRoute('przedmiotDodaj', 'PrzedmiotCtrl', $admin);
Utils::addRoute('przedmiotUsun', 'PrzedmiotCtrl', $admin);

// Konta użytkowników
Utils::addRoute('uzytkownicy', 'AdminCtrl', $admin);
Utils::addRoute('uzytkownikDodaj', 'AdminCtrl', $admin);
Utils::addRoute('uzytkownikUsun', 'AdminCtrl', $admin);
