{extends file="main.tpl"}
{block name=tytul}Przedmioty | Dziennik ucznia{/block}
{block name=tresc}
<h1>Przedmioty</h1>
<section class="karta">
    {if $przedmioty}
        <table>
            <tr><th>Nazwa</th>{if $uzytkownik.rola == 'admin'}<th></th>{/if}</tr>
            {foreach $przedmioty as $p}
                <tr>
                    <td>{$p.nazwa|escape}</td>
                    {if $uzytkownik.rola == 'admin'}
                        <td class="akcje">{include file="usun.tpl" akcja="przedmiotUsun" pole="id_przedmiotu" id=$p.id_przedmiotu}</td>
                    {/if}
                </tr>
            {/foreach}
        </table>
    {else}
        <p>Brak przedmiotów.</p>
    {/if}
</section>

{if $uzytkownik.rola == 'admin'}
    <section class="karta">
        <h2>Dodaj przedmiot</h2>
        <form method="post" action="{$conf->action_root}przedmiotDodaj">
            <input type="hidden" name="csrf" value="{$csrf|escape}">
            <label for="nazwa">Nazwa</label>
            <input id="nazwa" type="text" name="nazwa" maxlength="60" required>
            <button type="submit">Dodaj</button>
        </form>
    </section>
{/if}
{/block}
