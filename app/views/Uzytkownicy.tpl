{extends file="main.tpl"}
{block name=tytul}Użytkownicy | Dziennik ucznia{/block}
{block name=tresc}
<h1>Użytkownicy</h1>
<section class="karta">
    <table>
        <tr><th>Login</th><th>Rola</th><th>Uczeń</th><th></th></tr>
        {foreach $konta as $k}
            <tr>
                <td>{$k.login|escape}</td>
                <td>{$k.rola|escape}</td>
                <td>{if $k.id_ucznia}<a href="{$conf->action_root}uczen/{$k.id_ucznia}">{$k.imie|escape} {$k.nazwisko|escape}</a>{else}-{/if}</td>
                <td class="akcje">
                    {if $k.id_uzytkownika != $uzytkownik.id_uzytkownika}
                        {include file="usun.tpl" akcja="uzytkownikUsun" pole="id_uzytkownika" id=$k.id_uzytkownika}
                    {/if}
                </td>
            </tr>
        {/foreach}
    </table>
</section>

<section class="karta">
    <h2>Dodaj konto</h2>
    <form method="post" action="{$conf->action_root}uzytkownikDodaj">
        <input type="hidden" name="csrf" value="{$csrf|escape}">
        <label for="login">Login</label>
        <input id="login" type="text" name="login" maxlength="30" placeholder="małe litery, cyfry, _ lub ." required>
        <label for="haslo">Hasło</label>
        <input id="haslo" type="password" name="haslo" minlength="8" maxlength="100" autocomplete="new-password" required>
        <label for="rola">Rola</label>
        <select id="rola" name="rola">
            {foreach $role as $r}
                <option value="{$r}">{$r}</option>
            {/foreach}
        </select>
        <label for="id_ucznia">Uczeń (tylko dla roli uczen)</label>
        <select id="id_ucznia" name="id_ucznia">
            <option value="">brak</option>
            {foreach $uczniowieBezKonta as $u}
                <option value="{$u.id_ucznia}">{$u.nazwisko|escape} {$u.imie|escape}</option>
            {/foreach}
        </select>
        <button type="submit">Dodaj</button>
    </form>
</section>
{/block}
