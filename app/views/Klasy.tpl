{extends file="main.tpl"}
{block name=tytul}Klasy | Dziennik ucznia{/block}
{block name=tresc}
<h1>Klasy</h1>
<section class="karta">
    {if $klasy}
        <table>
            <tr><th>Nazwa</th><th>Rok szkolny</th>{if $uzytkownik.rola == 'admin'}<th></th>{/if}</tr>
            {foreach $klasy as $k}
                <tr>
                    <td>{$k.nazwa|escape}</td>
                    <td>{$k.rok_szkolny|escape}</td>
                    {if $uzytkownik.rola == 'admin'}
                        <td class="akcje">{include file="usun.tpl" akcja="klasaUsun" pole="id_klasy" id=$k.id_klasy}</td>
                    {/if}
                </tr>
            {/foreach}
        </table>
    {else}
        <p>Brak klas.</p>
    {/if}
</section>

{if $uzytkownik.rola == 'admin'}
    <section class="karta">
        <h2>Dodaj klasę</h2>
        <form method="post" action="{$conf->action_root}klasaDodaj">
            <input type="hidden" name="csrf" value="{$csrf|escape}">
            <label for="nazwa">Nazwa</label>
            <input id="nazwa" type="text" name="nazwa" maxlength="10" placeholder="np. 1A" required>
            <label for="rok_szkolny">Rok szkolny</label>
            <input id="rok_szkolny" type="text" name="rok_szkolny" maxlength="9" placeholder="np. 2026/2027" required>
            <button type="submit">Dodaj</button>
        </form>
    </section>
{/if}
{/block}
