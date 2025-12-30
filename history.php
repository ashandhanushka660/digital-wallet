<?php
session_start();
require_once 'Security.php'; 

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$client = new SoapClient(null, array('location' => "http://localhost:8080/my_wallet/server.php", 'uri' => "http://localhost:8080/my_wallet/server.php"));
try {
    $history = $client->getHistory($_SESSION['user_id']);
} catch (Exception $e) { $history = []; }
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header" style="padding-bottom: 40px;"><h2>📜 Activity</h2></div>
    <div class="card-container">
        <div class="card">
            <?php if(empty($history)): ?>
                <p style="text-align:center; color:gray;">No transactions yet.</p>
            <?php else: ?>
                <?php foreach($history as $t): ?>
                    <?php 
                        $is_sender = ($t['sender_id'] == $_SESSION['user_id']);
                        
                        // XSS CLEANING: Essential!
                        $raw_name = $is_sender ? $t['receiver_name'] : $t['sender_name'];
                        $safe_name = Security::clean($raw_name);

                        $display_name = $is_sender ? "To: " . $safe_name : "From: " . $safe_name;
                        $amount_class = $is_sender ? "minus" : "plus";
                        $amount_sign = $is_sender ? "- " : "+ ";
                    ?>
                    <div class="transaction-item">
                        <div class="t-icon"><?php echo $is_sender ? "📤" : "📥"; ?></div>
                        <div class="t-details">
                            <span class="t-title"><?php echo $display_name; ?></span>
                            <span class="t-date"><?php echo Security::clean($t['created_at']); ?></span>
                        </div>
                        <div class="t-amount <?php echo $amount_class; ?>">
                            <?php echo $amount_sign . "$" . Security::clean($t['amount']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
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