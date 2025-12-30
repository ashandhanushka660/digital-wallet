<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $u = $_POST['username'];
    $p = $_POST['password'];

    // Connect to SOAP Server
    $client = new SoapClient(null, array(
        'location' => "http://localhost:8080/my_wallet/server.php",
        'uri'      => "http://localhost:8080/my_wallet/server.php",
        'trace'    => 1
    ));

    try {
        // Call the register function
        $success = $client->register($u, $p);
        
        if ($success) {
            // Redirect to Login Page on success
            header("Location: login.php?msg=registered");
            exit();
        } else {
            $error = "❌ Username already taken! Try another.";
        }
    } catch (SoapFault $e) {
        $error = "System Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - My Wallet</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f2f5; margin: 0; }
        .register-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        h2 { margin-bottom: 10px; color: #333; }
        input { width: 100%; padding: 12px 0; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; text-indent: 10px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background-color: #2980b9; }
        .error { color: #e74c3c; background: #fadbd8; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
        .link { margin-top: 15px; display: block; color: #555; text-decoration: none; font-size: 14px; }
        .link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="register-box">
        <h2>📝 Create Account</h2>
        <p style="color:gray; font-size: 0.9em;">Get $100 bonus instantly!</p>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Choose a Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit">Sign Up</button>
        </form>

        <a href="login.php" class="link">Already have an account? Log In</a>
    </div>

</body>
</html>