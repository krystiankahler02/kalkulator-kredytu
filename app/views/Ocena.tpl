{extends file="main.tpl"}
{block name=tytul}Ocena | Dziennik ucznia{/block}
{block name=tresc}
<h1>Ocena</h1>
<section class="karta">
    <table class="dane">
        <tr><th>Uczeń</th><td>{$ocena.imie|escape} {$ocena.nazwisko|escape} ({$ocena.klasa|escape})</td></tr>
        <tr><th>Przedmiot</th><td>{$ocena.przedmiot|escape}</td></tr>
        <tr><th>Ocena</th><td class="ocena">{$ocena.wartosc|ocena}</td></tr>
        <tr><th>Data wystawienia</th><td>{$ocena.data_wystawienia|data}</td></tr>
    </table>
    <p class="akcje">
        <a href="{$conf->action_root}uczen/{$ocena.id_ucznia}">Wróć do ucznia</a>
        {if $uzytkownik.rola != 'uczen'}
            <a href="{$conf->action_root}ocenaEdycja/{$ocena.id_oceny}">Edytuj</a>
            {include file="usun.tpl" akcja="ocenaUsun" pole="id_oceny" id=$ocena.id_oceny}
        {/if}
    </p>
</section>
{/block}
