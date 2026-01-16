<?php
require_once 'User.php';
require_once 'Database.php';

class Organizer extends User {

    public function login($email, $password) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare(
        "SELECT * FROM users WHERE email=? AND role='organizer' AND is_active=1"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])) {
        $this->id = $user['id'];  
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = 'organizer';
        return true;
    }
    return false;
}



    public function register($username, $email, $password) {
        $db = Database::getInstance()->getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare(
            "INSERT INTO users (username,email,password,role)
             VALUES (?,?,?, 'organizer')"
        );
        return $stmt->execute([$username, $email, $hash]);
    }

    // creation des matches
    public function createMatch(
        $organizer_id, $team1, $team2, $date, $venue,
        $price1, $price2, $price3, $seats = 2000
    ) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            INSERT INTO matches
            (organizer_id, team1_id, team2_id, date_match, venue,
             category1_price, category2_price, category3_price, total_seats)
            VALUES (?,?,?,?,?,?,?,?,?)
        ");
        return $stmt->execute([
            $organizer_id, $team1, $team2, $date, $venue,
            $price1, $price2, $price3, $seats
        ]);
    }

    // statistique
    public function getStats() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT m.id, m.venue,
                   COUNT(t.id) AS tickets_sold,
                   SUM(
                       CASE
                           WHEN t.category=1 THEN m.category1_price
                           WHEN t.category=2 THEN m.category2_price
                           WHEN t.category=3 THEN m.category3_price
                       END
                   ) AS revenue
            FROM matches m
            LEFT JOIN tickets t ON m.id = t.match_id
            WHERE m.organizer_id = ?
            GROUP BY m.id
        ");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
