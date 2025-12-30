<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header" style="padding-bottom: 40px;"><h2>📥 Request Money</h2></div>
    <div class="card-container">
        <div class="card" style="text-align:center;">
            <p style="color:gray;">Show this QR code to the sender</p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=user_id_<?php echo $_SESSION['user_id']; ?>" alt="QR Code" style="margin:20px 0;">
            <p><strong>Your ID:</strong> <?php echo $_SESSION['user_id']; ?></p>
        </div>
        <div style="text-align:center; margin-top:20px;"><a href="index.php" style="color:#666;">Back Home</a></div>
    </div>
</body>
</html>