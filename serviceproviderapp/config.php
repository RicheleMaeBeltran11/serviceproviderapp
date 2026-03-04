<?php
// Central config shim - loads DB and defines common constants
require_once __DIR__ . '/connectdb.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/serviceproviderapp');
}

?>