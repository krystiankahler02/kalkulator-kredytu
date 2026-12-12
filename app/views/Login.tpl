{extends file="main.tpl"}
{block name=tytul}Logowanie | Dziennik ucznia{/block}
{block name=tresc}
<section class="karta waska">
    <h1>Logowanie</h1>
    <form method="post" action="{$conf->action_root}login">
        <label for="login">Login</label>
        <input id="login" type="text" name="login" maxlength="30" autocomplete="username" value="{$login|escape}">
        <label for="haslo">Hasło</label>
        <input id="haslo" type="password" name="haslo" maxlength="100" autocomplete="current-password">
        <button type="submit">Zaloguj</button>
    </form>
</section>
{/block}
