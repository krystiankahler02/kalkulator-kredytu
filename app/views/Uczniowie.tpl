{extends file="main.tpl"}
{block name=tytul}Uczniowie | Dziennik ucznia{/block}
{block name=tresc}
<h1>Uczniowie</h1>

<form class="szukaj" method="get" action="{$conf->action_root}uczniowie">
    <input type="text" name="szukaj" maxlength="50" placeholder="Imię lub nazwisko" value="{$szukaj|escape}">
    <button type="submit">Szukaj</button>
    {if $szukaj != ''}<a href="{$conf->action_root}uczniowie">Wyczyść</a>{/if}
</form>

<section class="karta">
    {if $uczniowie}
        <table>
            <tr><th>Nazwisko</th><th>Imię</th><th>Klasa</th><th></th></tr>
            {foreach $uczniowie as $u}
                <tr>
                    <td>{$u.nazwisko|escape}</td>
                    <td>{$u.imie|escape}</td>
                    <td>{$u.klasa|escape}</td>
                    <td class="akcje">
                        <a href="{$conf->action_root}uczen/{$u.id_ucznia}">Szczegóły</a>
                        {if $uzytkownik.rola == 'admin'}
                            {include file="usun.tpl" akcja="uczenUsun" pole="id_ucznia" id=$u.id_ucznia}
                        {/if}
                    </td>
                </tr>
            {/foreach}
        </table>
        {if $liczbaStron > 1}
            <p class="strony">
                {if $strona > 1}<a href="{$conf->action_root}uczniowie?szukaj={$szukaj|escape:'url'}&amp;strona={$strona - 1}">« Poprzednia</a>{/if}
                {for $nr = 1 to $liczbaStron}
                    {if $nr == $strona}<strong>{$nr}</strong>{else}<a href="{$conf->action_root}uczniowie?szukaj={$szukaj|escape:'url'}&amp;strona={$nr}">{$nr}</a>{/if}
                {/for}
                {if $strona < $liczbaStron}<a href="{$conf->action_root}uczniowie?szukaj={$szukaj|escape:'url'}&amp;strona={$strona + 1}">Następna »</a>{/if}
            </p>
            <p class="opis">Strona {$strona} z {$liczbaStron}</p>
        {/if}
    {elseif $szukaj != ''}
        <p>Brak wyników.</p>
    {else}
        <p>Brak uczniów.</p>
    {/if}
</section>

{if $uzytkownik.rola == 'admin'}
    <section class="karta">
        <h2>Dodaj ucznia</h2>
        <form method="post" action="{$conf->action_root}uczenDodaj">
            <input type="hidden" name="csrf" value="{$csrf|escape}">
            <label for="imie">Imię</label>
            <input id="imie" type="text" name="imie" maxlength="50" required>
            <label for="nazwisko">Nazwisko</label>
            <input id="nazwisko" type="text" name="nazwisko" maxlength="50" required>
            <label for="id_klasy">Klasa</label>
            <select id="id_klasy" name="id_klasy" required>
                {foreach $klasy as $k}
                    <option value="{$k.id_klasy}">{$k.nazwa|escape} ({$k.rok_szkolny|escape})</option>
                {/foreach}
            </select>
            <button type="submit">Dodaj</button>
        </form>
        <p class="opis">Usunięcie ucznia usuwa też jego oceny i konto.</p>
    </section>
{/if}
{/block}
