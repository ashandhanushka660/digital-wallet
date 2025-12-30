<?php
// WalletService.php
require_once 'Database.php';

class WalletService {
    
    // Helper: Enforce strict username rules (letters/numbers only)
    private function isValidUsername($username) {
        return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
    }

    // Feature 1: Register (Secure)
    public function register($username, $password) {
        // Validation Shield
        if (!$this->isValidUsername($username)) return "❌ Invalid username format.";
        if (strlen($password) < 6) return "❌ Password must be at least 6 characters.";

        $db = Database::getInstance();
        
        // Duplicate Check
        $check = $db->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) return false;

        // Hash Password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $db->prepare("INSERT INTO users (username, password, balance) VALUES (?, ?, 100.00)"); 
            return $stmt->execute([$username, $hashedPassword]);
        } catch (Exception $e) {
            error_log("Register Error: " . $e->getMessage()); // Save error to file
            return "❌ System Error. Please try again.";
        }
    }

    // Feature 2: Login (Secure)
    public function login($username, $password) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify Hash
        if ($user && password_verify($password, $user['password'])) {
            return $user['id']; 
        } else {
            return 0; 
        }
    }

    // Feature 3: Transfer (Secure Transaction)
    public function transfer($senderId, $receiverUsername, $amount) {
        $db = Database::getInstance();
        
        if ($amount <= 0) return "❌ Invalid amount.";
        if (!$this->isValidUsername($receiverUsername)) return "❌ Invalid username.";

        try {
            $db->beginTransaction(); // Start "All or Nothing" mode

            // 1. Find Receiver
            $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$receiverUsername]);
            $receiver = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$receiver) {
                $db->rollBack();
                return "❌ User '$receiverUsername' not found.";
            }
            $receiverId = $receiver['id'];

            if ($senderId == $receiverId) {
                $db->rollBack();
                return "❌ Cannot send to self.";
            }

            // 2. Check Balance (Lock row)
            $balanceQuery = $db->prepare("SELECT balance FROM users WHERE id = ? FOR UPDATE");
            $balanceQuery->execute([$senderId]);
            $currentBalance = $balanceQuery->fetchColumn();

            if ($currentBalance < $amount) {
                $db->rollBack();
                return "❌ Insufficient funds.";
            }

            // 3. Move Money
            $deduct = $db->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
            $add = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            
            $deduct->execute([$amount, $senderId]);
            $add->execute([$amount, $receiverId]);
            
            // 4. Record History
            $record = $db->prepare("INSERT INTO transactions (sender_id, receiver_id, amount) VALUES (?, ?, ?)");
            $record->execute([$senderId, $receiverId, $amount]);

            $db->commit(); // Save changes
            return "✅ Success! Sent $$amount to $receiverUsername.";

        } catch (Exception $e) {
            $db->rollBack(); // Undo changes
            error_log("Transfer Error: " . $e->getMessage());
            return "❌ System Error. Transfer cancelled.";
        }
    }

    // Feature 4: Get Balance
    public function getBalance($userId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT balance FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    // Feature 5: Top Up
    public function topUp($userId, $amount) {
        $db = Database::getInstance();
        if ($amount <= 0) return "❌ Invalid amount.";
        $stmt = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$amount, $userId]);
        $record = $db->prepare("INSERT INTO transactions (sender_id, receiver_id, amount) VALUES (0, ?, ?)");
        $record->execute([$userId, $amount]);
        return "✅ Added $$amount to your wallet.";
    }

    // Feature 6: Get History
    public function getHistory($userId) {
        $db = Database::getInstance();
        $sql = "SELECT t.*, u_sender.username as sender_name, u_receiver.username as receiver_name 
                FROM transactions t 
                LEFT JOIN users u_sender ON t.sender_id = u_sender.id
                LEFT JOIN users u_receiver ON t.receiver_id = u_receiver.id
                WHERE sender_id = ? OR receiver_id = ? 
                ORDER BY created_at DESC LIMIT 10";
        $stmt = $db->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}