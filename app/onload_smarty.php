<?php

/*
 * The script automatically executed when getSmarty() is called for the first time.
 * Use it to setup the engine or pass additional variables that are always needed.
 */
function url($params, $smarty)
{
  $action = '';
  if (isset($params['action'])){
      $action = $params['action'];
      unset($params['action']);
  }
  return \core\Utils::URL($action, $params);
}

function rel_url($params, $smarty)
{
  $action = '';
  if (isset($params['action'])){
      $action = $params['action'];
      unset($params['action']);
  }
  return \core\Utils::relURL($action, $params);
}

// Ocena w zapisie szkolnym, np. 4.5 -> 4+
function ocena_tekst($wartosc)
{
  $liczba = (float) $wartosc;
  return floor($liczba) == $liczba ? (string) (int) $liczba : (int) floor($liczba) . '+';
}

// Data w formacie dd.mm.rrrr
function data_tekst($data)
{
  $d = DateTime::createFromFormat('Y-m-d', (string) $data);
  return $d ? $d->format('d.m.Y') : '';
}

\core\App::getSmarty()->registerPlugin("function","url", "url");
\core\App::getSmarty()->registerPlugin("function","rel_url", "rel_url");
\core\App::getSmarty()->registerPlugin("modifier","ocena", "ocena_tekst");
\core\App::getSmarty()->registerPlugin("modifier","data", "data_tekst");

// Skompilowane szablony poza katalogiem public
\core\App::getSmarty()->setCompileDir(\core\App::getConf()->root_path . '/templates_c');

#assign variables
\core\App::getSmarty()->assign('uzytkownik', \app\Pomocnik::uzytkownik());
\core\App::getSmarty()->assign('csrf', \app\Pomocnik::token());
