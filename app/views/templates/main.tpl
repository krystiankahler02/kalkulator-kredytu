<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{block name=tytul}Dziennik ucznia{/block}</title>
    <link rel="stylesheet" href="{$conf->app_root}/css/style.css">
</head>
<body>
<div class="container">
    <header class="site-header">
        <a class="brand" href="{$conf->action_root}start">Dziennik ucznia</a>
        {if $uzytkownik}
            <nav class="menu">
                <a href="{$conf->action_root}start">Start</a>
                {if $uzytkownik.rola == 'uczen'}
                    <a href="{$conf->action_root}uczen/{$uzytkownik.id_ucznia}">Moje dane</a>
                    <a href="{$conf->action_root}oceny">Moje oceny</a>
                {else}
                    <a href="{$conf->action_root}uczniowie">Uczniowie</a>
                    <a href="{$conf->action_root}oceny">Oceny</a>
                    <a href="{$conf->action_root}przedmioty">Przedmioty</a>
                    <a href="{$conf->action_root}klasy">Klasy</a>
                    {if $uzytkownik.rola == 'admin'}
                        <a href="{$conf->action_root}uzytkownicy">Użytkownicy</a>
                    {/if}
                {/if}
                <a href="{$conf->action_root}logout">Wyloguj ({$uzytkownik.login|escape})</a>
            </nav>
        {/if}
    </header>

    <main>
        {foreach $msgs->getMessages() as $msg}
            <p class="komunikat {if $msg->isError()}blad{else}info{/if}">{$msg->text|escape}</p>
        {/foreach}

        {block name=tresc}{/block}
    </main>

    <footer class="site-footer">Dziennik ucznia · PHP i Amelia</footer>
</div>
</body>
</html>
