<form class="w-linii" method="post" action="{$conf->action_root}{$akcja}" onsubmit="return confirm('Na pewno usunąć?');">
    <input type="hidden" name="csrf" value="{$csrf|escape}">
    <input type="hidden" name="{$pole}" value="{$id|escape}">
    <button type="submit" class="maly usun">Usuń</button>
</form>
