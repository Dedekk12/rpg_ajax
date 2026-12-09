<?php

//Mostrar erros PHP 
ini_set('display errors',1);
error_reporting(E_ALL);

//Configurações de servidor
define("DB_HOST","localhost:3306");
define("DB_NAME","db_rpg");
define("DB_USER","root");
define("DB_PASSWORD", "bancodedados");

//Configurações de ambiente
define("AMB_DEV",true);

//Configuração de acesso
define("BASE_URL","/Dedekk/langParaWeb/atividades_av/4Bimestre/rpg_ajax-main/sistema/");