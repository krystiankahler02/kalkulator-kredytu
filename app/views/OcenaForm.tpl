{extends file="main.tpl"}
{block name=tytul}{if $ocena.id_oceny}Edycja oceny{else}Nowa ocena{/if} | Dziennik ucznia{/block}
{block name=tresc}
<h1>{if $ocena.id_oceny}Edycja oceny{else}Nowa ocena{/if}</h1>
<section class="karta waska">
    <form method="post" action="{$conf->action_root}ocenaZapisz">
        <input type="hidden" name="csrf" value="{$csrf|escape}">
        <input type="hidden" name="id_oceny" value="{$ocena.id_oceny|escape}">

        <label for="id_ucznia">Uczeń</label>
        <select id="id_ucznia" name="id_ucznia" required>
            <option value="">wybierz ucznia</option>
            {foreach $uczniowie as $u}
                <option value="{$u.id_ucznia}"{if $u.id_ucznia == $ocena.id_ucznia} selected{/if}>{$u.nazwisko|escape} {$u.imie|escape} ({$u.klasa|escape})</option>
            {/foreach}
        </select>

        <label for="id_przedmiotu">Przedmiot</label>
        <select id="id_przedmiotu" name="id_przedmiotu" required>
            <option value="">wybierz przedmiot</option>
            {foreach $przedmioty as $p}
                <option value="{$p.id_przedmiotu}"{if $p.id_przedmiotu == $ocena.id_przedmiotu} selected{/if}>{$p.nazwa|escape}</option>
            {/foreach}
        </select>

        <label for="wartosc">Ocena</label>
        <select id="wartosc" name="wartosc" required>
            <option value="">wybierz ocenę</option>
            {foreach $wartosci as $w}
                <option value="{$w}"{if $w == $ocena.wartosc} selected{/if}>{$w|ocena}</option>
            {/foreach}
        </select>

        <label for="data_wystawienia">Data wystawienia</label>
        <input id="data_wystawienia" type="date" name="data_wystawienia" value="{$ocena.data_wystawienia|escape}" required>

        <button type="submit">Zapisz</button>
    </form>
    <p><a href="{$conf->action_root}oceny">Anuluj</a></p>
</section>
{/block}
