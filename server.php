<?php
// server.php

// 1. Disable caching so changes take effect immediately
ini_set("soap.wsdl_cache_enabled", "0");

// 2. CRITICAL: Turn off error printing. 
// If PHP prints a "Notice" or "Warning" into the output, it breaks the XML.
ini_set('display_errors', 0);

require_once 'WalletService.php';

// 3. Start the Server
$options = array('uri' => 'http://localhost:8080/my_wallet/server.php');
$server = new SoapServer(null, $options);

$server->setClass('WalletService');

// 4. Handle the request
$server->handle();
?>