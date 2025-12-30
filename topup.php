<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client = new SoapClient(null, array('location' => "http://localhost:8080/my_wallet/server.php", 'uri' => "http://localhost:8080/my_wallet/server.php"));
    try {
        $msg = $client->topUp($_SESSION['user_id'], $_POST['amount']);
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
    <div class="header" style="padding-bottom: 40px;"><h2>➕ Top Up</h2></div>
    <div class="card-container">
        <div class="card">
            <?php if($msg): ?><div style="background:#e8f4fd; color:#003366; padding:10px; border-radius:5px; margin-bottom:15px; text-align:center;"><?php echo $msg; ?></div><?php endif; ?>
            
            <form method="POST">
                <label>Amount to Add ($)</label>
                <input type="number" name="amount" placeholder="50.00" step="0.01" required>
                <button type="submit" class="btn-primary" style="margin-top:20px;">Add Funds</button>
            </form>
        </div>
        <div style="text-align:center; margin-top:20px;"><a href="index.php" style="color:#666;">Back Home</a></div>
    </div>
</body>
</html>