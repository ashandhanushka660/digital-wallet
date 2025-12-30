<?php
// debug_register.php

// 1. Force PHP to show all errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>🕵️ Registration Debugger</h2>";

// 2. Check if WalletService.php loads correctly
echo "Loading WalletService.php... ";
try {
    require_once 'WalletService.php';
    echo "<span style='color:green'><b>OK</b></span><br>";
} catch (Throwable $e) {
    echo "<br><span style='color:red'><b>CRASH:</b> " . $e->getMessage() . "</span>";
    echo "<br><i>Check line " . $e->getLine() . " in WalletService.php</i>";
    exit(); // Stop here
}

// 3. Check Database Connection
echo "Testing Database Connection... ";
try {
    $db = Database::getInstance();
    echo "<span style='color:green'><b>OK</b></span><br>";
} catch (Throwable $e) {
    echo "<br><span style='color:red'><b>DB ERROR:</b> " . $e->getMessage() . "</span>";
    exit();
}

// 4. Test Registration Logic
echo "Attempting to register user 'debug_user_99'... ";
try {
    $service = new WalletService();
    $result = $service->register("debug_user_99", "pass123");
    
    if ($result) {
        echo "<span style='color:green'><b>SUCCESS!</b> User created.</span>";
    } else {
        echo "<span style='color:orange'><b>FAILED (Logic):</b> Username might already exist.</span>";
    }
} catch (Throwable $e) {
    echo "<br><span style='color:red'><b>LOGIC CRASH:</b> " . $e->getMessage() . "</span>";
    echo "<br><i>This is the real error causing your 500 code.</i>";
}
?>