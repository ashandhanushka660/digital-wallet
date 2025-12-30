<?php
// 1. Start the session (The "Memory" of the browser)
session_start();

// 2. Check if the user clicked the "Log In" button (POST request)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get the data typed in the form
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    // 3. Connect to the SOAP Server (Note: We use port 8080 here)
    // If your XAMPP uses a different port, change 8080 to that port.
    $client = new SoapClient(null, array(
        'location' => "http://localhost:8080/my_wallet/server.php",
        'uri'      => "http://localhost:8080/my_wallet/server.php",
        'trace'    => 1
    ));

    try {
        // 4. Send the username/password to the Backend Service to check
        // We expect the service to return the User ID (e.g., 1) or 0 if failed.
        $userId = $client->login($input_username, $input_password);
        
        if ($userId > 0) {
            // SUCCESS: Login verified!
            // Save the User ID into the session "wristband"
            $_SESSION['user_id'] = $userId;
            
            // Redirect the user to the Dashboard
            header("Location: index.php");
            exit();
        } else {
            // FAILURE: Wrong credentials
            $error = "❌ Wrong username or password!";
        }
    } catch (SoapFault $e) {
        // ERROR: Connection failed
        $error = "System Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - My Wallet</title>
    <style>
        /* Simple CSS to make it look nice */
        body { 
            font-family: Arial, sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            background-color: #f0f2f5; 
            margin: 0;
        }
        .login-box { 
            background: white; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            width: 300px; 
            text-align: center; 
        }
        h2 { margin-bottom: 20px; color: #333; }
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 12px 0; /* Adjusted padding */
            margin: 10px 0; 
            border: 1px solid #ccc; 
            border-radius: 5px; 
            text-indent: 10px; /* Text isn't right against the edge */
            box-sizing: border-box; /* Keeps width consistent */
        }
        button { 
            width: 100%; 
            padding: 12px; 
            background-color: #2ecc71; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px; 
            font-weight: bold;
            margin-top: 10px;
        }
        button:hover { background-color: #27ae60; }
        .error { 
            color: #e74c3c; 
            background: #fadbd8;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>🔒 Secure Login</h2>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Log In</button>
        </form>
    </div>

</body>
</html>