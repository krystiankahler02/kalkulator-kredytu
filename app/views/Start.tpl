{extends file="main.tpl"}
{block name=tresc}
{if $uzytkownik.rola == 'uczen'}
    <h1>Witaj, {$uczen.imie|escape}</h1>
    <section class="karta">
        <h2>Twoje dane</h2>
        <table class="dane">
            <tr><th>Imię i nazwisko</th><td>{$uczen.imie|escape} {$uczen.nazwisko|escape}</td></tr>
            <tr><th>Klasa</th><td>{$uczen.klasa|escape}</td></tr>
            <tr><th>Rok szkolny</th><td>{$uczen.rok_szkolny|escape}</td></tr>
        </table>
        <p>
            <a href="{$conf->action_root}uczen/{$uczen.id_ucznia}">Moje dane i oceny</a> ·
            <a href="{$conf->action_root}oceny">Lista moich ocen</a>
        </p>
    </section>
{else}
    <h1>Witaj, {$uzytkownik.login|escape}</h1>
    <p class="opis">Zalogowano jako: {if $uzytkownik.rola == 'admin'}administrator{else}nauczyciel{/if}.</p>
    <section class="karta">
        <h2>Ostatnio wystawione oceny</h2>
        {if $ostatnie}
            <table>
                <tr><th>Data</th><th>Uczeń</th><th>Przedmiot</th><th>Ocena</th></tr>
                {foreach $ostatnie as $o}
                    <tr>
                        <td>{$o.data_wystawienia|data}</td>
                        <td><a href="{$conf->action_root}uczen/{$o.id_ucznia}">{$o.nazwisko|escape} {$o.imie|escape}</a></td>
                        <td>{$o.przedmiot|escape}</td>
                        <td class="ocena"><a href="{$conf->action_root}ocena/{$o.id_oceny}">{$o.wartosc|ocena}</a></td>
                    </tr>
                {/foreach}
            </table>
        {else}
            <p>Brak ocen.</p>
        {/if}
        <p><a class="przycisk" href="{$conf->action_root}ocenaNowa">Dodaj ocenę</a></p>
    </section>
{/if}
{/block}
