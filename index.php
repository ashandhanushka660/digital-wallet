<?php
// index.php - Dashboard
session_start();
require_once 'Security.php'; // Load Shield
require_once 'Database.php'; // Load DB to get username

// 1. Security Check
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$current_user_id = $_SESSION['user_id'];
$username = "User"; // Default fallback

try {
    // 2. Fetch Username directly (Efficient)
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$current_user_id]);
    $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($userRow) {
        // Clean the name immediately for display
        $username = Security::clean($userRow['username']);
    }

    // 3. Fetch Balance via SOAP Service
    $client = new SoapClient(null, array(
        'location' => "http://localhost:8080/my_wallet/server.php",
        'uri'      => "http://localhost:8080/my_wallet/server.php",
        'trace'    => 1
    ));
    $balance = $client->getBalance($current_user_id);

} catch (Exception $e) {
    $balance = "---";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>My Wallet</title>
</head>
<body>

    <div class="header">
        <div style="font-size: 1.2em; margin-bottom: 20px; opacity: 0.9;">
            Welcome, <b><?php echo $username; ?></b> 👋
        </div>

        <div class="balance-title">Account Balance</div>
        <div class="balance-amount">$<?php echo number_format((float)$balance, 2); ?></div>
    </div>

    <div class="card-container">
        <div class="card">
            <div class="action-grid">
                <a href="transfer.php" class="action-btn">
                    <div class="icon-circle">💸</div>
                    Pay
                </a>
                <a href="request.php" class="action-btn">
                    <div class="icon-circle">📥</div>
                    Request
                </a>
                <a href="topup.php" class="action-btn">
                    <div class="icon-circle">➕</div>
                    Top Up
                </a>
                <a href="scan.php" class="action-btn">
                    <div class="icon-circle">📷</div>
                    Scan
                </a>
            </div>
        </div>

        <h3>Recent Activity</h3>
        <div class="card">
            <div style="text-align:center; color:gray; padding:20px;">
                <p>Check your latest transactions securely.</p>
                <a href="history.php" style="color:#003366; text-decoration:none; font-weight:bold;">View Full History →</a>
            </div>
        </div>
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