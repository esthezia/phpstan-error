<?php

define('BASE_PATH', dirname(__FILE__));

// load the environmental variables
define('ENV', parse_ini_file(BASE_PATH . '/.env'));

require_once BASE_PATH . '/vendor/autoload.php';

require_once BASE_PATH . '/app/config/database.php';
