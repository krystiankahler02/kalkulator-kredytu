# Dziennik ucznia

Prosta aplikacja bazodanowa w PHP oparta na frameworku Amelia (routing, kontrolery, widoki Smarty, Medoo).
Pozwala przeglądać uczniów, przedmioty i oceny oraz wystawiać oceny. Dostęp zależy od roli użytkownika.

## Uruchomienie w XAMPP

1. Umieść projekt w katalogu `htdocs/kalkulator-kredytu` (np. `C:\xampp\htdocs\kalkulator-kredytu`).
2. Uruchom Apache i MySQL w panelu XAMPP.
3. Zaimportuj plik `database.sql` w phpMyAdmin (tworzy bazę `dziennik_ucznia` z danymi testowymi).
4. Otwórz `http://localhost/kalkulator-kredytu/public/`.

Katalog `templates_c` musi być zapisywalny dla serwera WWW (Smarty zapisuje tam skompilowane szablony).

## Konta testowe

| Login | Hasło | Rola |
|---|---|---|
| `admin` | `admin123` | admin |
| `nauczyciel` | `nauczyciel123` | nauczyciel |
| `anowak` | `uczen123` | uczen (Anna Nowak, 1A) |
| `pwisniewski` | `uczen123` | uczen (Piotr Wiśniewski, 1A) |

## Role

- **admin** — zarządza klasami, przedmiotami, uczniami i kontami, dodaje, edytuje i usuwa oceny.
- **nauczyciel** — widzi klasy, uczniów i przedmioty, dodaje, edytuje i usuwa oceny.
- **uczen** — widzi tylko swoje dane i swoje oceny.

## Baza danych

Tabele: `klasy`, `uzytkownicy`, `przedmioty`, `uczniowie`, `oceny`.
Tabela `uzytkownicy` ma dodatkową kolumnę `id_ucznia` (NULL, UNIQUE, klucz obcy do `uczniowie`), która łączy konto z rolą `uczen` z jednym uczniem. Dla admina i nauczyciela ma wartość NULL.

Oceny przyjmują wartości od 1 do 6 co 0,5 (np. 4,5 jest wyświetlane jako 4+).

Dane testowe: 3 klasy, 6 przedmiotów, 78 uczniów i 15 ocen. Lista uczniów jest dzielona na strony po 10 (parametr GET `strona`).

## Struktura

- `app/controllers` — kontrolery: `LoginCtrl`, `StartCtrl`, `UczenCtrl`, `OcenaCtrl`, `KlasaCtrl`, `PrzedmiotCtrl`, `AdminCtrl`
- `app/Pomocnik.class.php` — wspólne funkcje (walidacja ID, token CSRF, komunikaty)
- `app/views` — widoki Smarty, układ strony w `app/views/templates/main.tpl`
- `public` — jedyny publiczny punkt wejścia aplikacji oraz style
- `routing.php` — trasy i role
- `database.sql` — schemat bazy i dane testowe

## Bezpieczeństwo

- Trasy są chronione rolami Amelii (`RoleUtils`), a dostęp do rekordów jest sprawdzany po stronie serwera.
- Plik `.htaccess` w katalogu głównym blokuje bezpośredni dostęp do wszystkiego poza `public`.
- Hasła są zapisane jako `password_hash`, logowanie używa `password_verify`.
- Zapytania wykonuje Medoo z parametrami, formularze zmieniające dane mają token CSRF.
