<?php
session_start();
require_once 'Security.php'; // Load Shield

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$msg = "";
$csrf_token = Security::generateCsrfToken(); // Create token

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // SECURITY CHECK: Verify Token
    Security::checkCsrfToken($_POST['csrf_token']);

    $client = new SoapClient(null, array('location' => "http://localhost:8080/my_wallet/server.php", 'uri' => "http://localhost:8080/my_wallet/server.php"));
    try {
        $msg = $client->transfer($_SESSION['user_id'], $_POST['receiver'], $_POST['amount']);
    } catch (SoapFault $e) { $msg = "Error: " . $e->getMessage(); }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header" style="padding-bottom: 40px;"><h2>💸 Send Money</h2></div>

    <div class="card-container">
        <div class="card">
            <?php if($msg): ?>
                <div style="background:#e8f4fd; color:#003366; padding:10px; border-radius:5px; margin-bottom:15px; text-align:center;">
                    <?php echo Security::clean($msg); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                <label>Receiver Username</label>
                <input type="text" name="receiver" placeholder="e.g. john_doe" required>
                
                <label>Amount ($)</label>
                <input type="number" name="amount" placeholder="0.00" step="0.01" required>
                
                <button type="submit" class="btn-primary" style="margin-top:20px;">Send Now</button>
            </form>
        </div>
        <div style="text-align:center; margin-top:20px;"><a href="index.php" style="color:#666; text-decoration:none;">Cancel</a></div>
    </div>
</body>
</html>