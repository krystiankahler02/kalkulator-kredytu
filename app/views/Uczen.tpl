{extends file="main.tpl"}
{block name=tytul}{$uczen.imie|escape} {$uczen.nazwisko|escape} | Dziennik ucznia{/block}
{block name=tresc}
<h1>{$uczen.imie|escape} {$uczen.nazwisko|escape}</h1>
<p class="opis">Klasa {$uczen.klasa|escape}, rok szkolny {$uczen.rok_szkolny|escape}</p>

<section class="karta">
    <h2>Oceny</h2>
    {if $oceny}
        <table>
            <tr><th>Przedmiot</th><th>Ocena</th><th>Data</th><th></th></tr>
            {foreach $oceny as $o}
                <tr>
                    <td>{$o.przedmiot|escape}</td>
                    <td class="ocena">{$o.wartosc|ocena}</td>
                    <td>{$o.data_wystawienia|data}</td>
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
    {if $uzytkownik.rola != 'uczen'}
        <p><a class="przycisk" href="{$conf->action_root}ocenaNowa/{$uczen.id_ucznia}">Dodaj ocenę</a></p>
    {/if}
</section>
{/block}
