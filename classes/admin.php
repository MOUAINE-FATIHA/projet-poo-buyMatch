<?php
require_once 'User.php';
require_once 'Database.php';

class Admin extends User {

    public function login($email, $password) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare(
        "SELECT * FROM users WHERE email=? AND role='admin' AND is_active=1"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])) {
        $this->id = $user['id'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = 'admin';
        return true;
    }
    return false;
}



    public function register($username, $email, $password) {
        $db = Database::getInstance()->getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        return $db->prepare(
            "INSERT INTO users (username,email,password,role)
             VALUES (?,?,?, 'admin')"
        )->execute([$username, $email, $hash]);
    }

    public function getAllUsers() {
        $db = Database::getInstance()->getConnection();
        return $db->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPendingMatches() {
        $db = Database::getInstance()->getConnection();
        return $db->query(
            "SELECT * FROM matches WHERE status='pending'"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function toggleUserStatus($id, $status) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE users SET is_active=? WHERE id=?");
        return $stmt->execute([$status, $id]);
    }

    public function validateMatch($id, $status) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE matches SET status=? WHERE id=?");
        return $stmt->execute([$status, $id]);
    }

    public function getGlobalStats() {
        $db = Database::getInstance()->getConnection();
        return $db->query("
            SELECT
            (SELECT COUNT(*) FROM users) AS total_users,
            (SELECT COUNT(*) FROM matches WHERE status='approved') AS total_matches,
            (SELECT COUNT(*) FROM tickets) AS total_tickets,
            (SELECT SUM(
                CASE
                    WHEN t.category=1 THEN m.category1_price
                    WHEN t.category=2 THEN m.category2_price
                    WHEN t.category=3 THEN m.category3_price
                END
            ) FROM tickets t JOIN matches m ON t.match_id=m.id) AS revenue
        ")->fetch(PDO::FETCH_ASSOC);
    }
}
