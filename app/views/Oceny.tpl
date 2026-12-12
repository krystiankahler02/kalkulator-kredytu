{extends file="main.tpl"}
{block name=tytul}Oceny | Dziennik ucznia{/block}
{block name=tresc}
<h1>{if $uzytkownik.rola == 'uczen'}Moje oceny{else}Oceny{/if}</h1>

{if $uzytkownik.rola != 'uczen'}
    <p><a class="przycisk" href="{$conf->action_root}ocenaNowa">Dodaj ocenę</a></p>
{/if}

<section class="karta">
    {if $oceny}
        <table>
            <tr>
                <th>Data</th>
                {if $uzytkownik.rola != 'uczen'}<th>Uczeń</th><th>Klasa</th>{/if}
                <th>Przedmiot</th>
                <th>Ocena</th>
                <th></th>
            </tr>
            {foreach $oceny as $o}
                <tr>
                    <td>{$o.data_wystawienia|data}</td>
                    {if $uzytkownik.rola != 'uczen'}
                        <td><a href="{$conf->action_root}uczen/{$o.id_ucznia}">{$o.nazwisko|escape} {$o.imie|escape}</a></td>
                        <td>{$o.klasa|escape}</td>
                    {/if}
                    <td>{$o.przedmiot|escape}</td>
                    <td class="ocena">{$o.wartosc|ocena}</td>
                    <td class="akcje">
                        <a href="{$conf->action_root}ocena/{$o.id_oceny}">Podgląd</a>
                        {if $uzytkownik.rola != 'uczen'}
                            <a href="{$conf->action_root}ocenaEdycja/{$o.id_oceny}">Edytuj</a>
                            {include file="usun.tpl" akcja="ocenaUsun" pole="id_oceny" id=$o.id_oceny}
                        {/if}
                    </td>
                </tr>
            {/foreach}
        </table>
    {else}
        <p>Brak ocen.</p>
    {/if}
</section>
{/block}
