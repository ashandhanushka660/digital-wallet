<?php
echo "<h1>🕵️ Server Diagnostic Tool</h1>";

// 1. Check which configuration file is actually being used
echo "<p><strong>Loaded Configuration File:</strong> " . php_ini_loaded_file() . "</p>";

// 2. Check if the MySQL Driver is loaded
if (extension_loaded('pdo_mysql')) {
    echo "<h2 style='color:green'>✅ SUCCESS: MySQL Driver is LOADED!</h2>";
} else {
    echo "<h2 style='color:red'>❌ ERROR: MySQL Driver is NOT Loaded.</h2>";
    echo "<p>Please verify the file path above matches the file you edited.</p>";
}

// 3. List all PDO drivers found
echo "<h3>Available Drivers:</h3>";
$drivers = pdo_drivers();
if ($drivers) {
    echo "<ul>";
    foreach ($drivers as $driver) {
        echo "<li>$driver</li>";
    }
    echo "</ul>";
} else {
    echo "No PDO drivers found.";
}
?>