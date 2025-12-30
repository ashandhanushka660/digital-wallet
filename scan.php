<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .scan-box { background: black; width: 100%; height: 300px; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 20px;}
    </style>
</head>
<body>
    <div class="header" style="padding-bottom: 40px;"><h2>📷 Scan QR</h2></div>
    <div class="card-container">
        <div class="card">
            <div class="scan-box">
                [ Camera Feed Simulation ]
            </div>
            <p style="text-align:center; color:gray;">Align QR code within the frame</p>
            <a href="transfer.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none;">Enter Manually</a>
        </div>
        <div style="text-align:center; margin-top:20px;"><a href="index.php" style="color:#666;">Back Home</a></div>
    </div>
</body>
</html>