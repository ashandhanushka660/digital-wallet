<?php
session_start();
require_once 'Security.php'; 
require_once 'Database.php';

// Security Check
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Fetch User Data
$db = Database::getInstance();
$stmt = $db->prepare("SELECT username, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$username = Security::clean($user['username']);
$date = date("M Y", strtotime($user['created_at']));
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Profile</title>
</head>
<body>

    <div class="header" style="padding-bottom: 40px;">
        <h2>⚙️ My Profile</h2>
    </div>

    <div class="card-container">
        <div class="card" style="text-align:center;">
            <div style="width:80px; height:80px; background:#e0f7fa; border-radius:50%; margin:0 auto 15px auto; line-height:80px; font-size:2em;">👤</div>
            <h3><?php echo $username; ?></h3>
            <p style="color:gray;">Member since: <?php echo $date; ?></p>
        </div>

        <div class="card">
            <div class="transaction-item" onclick="alert('Settings coming soon!')">
                <div class="t-icon">🔒</div>
                <div class="t-details"><span class="t-title">Security Settings</span></div>
                <div class="t-amount"> > </div>
            </div>
        </div>

        <a href="logout.php" class="btn-primary" style="background-color:#e74c3c; display:flex; align-items:center; justify-content:center; text-decoration:none; margin-top:15px; gap:10px;">
            
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            
            Log Out
        </a>
    </div>

  <div class="bottom-nav">
        <a href="index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <span class="nav-icon">🏠</span>
            Home
        </a>

        <a href="history.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'history.php' ? 'active' : ''; ?>">
            <span class="nav-icon">📜</span>
            Activity
        </a>

        <a href="logout.php" class="nav-item" style="color: #e74c3c;">
            <span class="nav-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </span>
            Logout
        </a>
    </div>

</body>
</html>