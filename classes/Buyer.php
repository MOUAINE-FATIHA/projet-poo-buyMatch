<?php
require_once 'User.php';
require_once 'Database.php';
require_once 'Ticket.php';

class Buyer extends User
{

    private Ticket $ticket;

    public function __construct($id, $username, $email, $password, $role)
    {
        parent::__construct($id, $username, $email, $password, $role);
        $this->ticket = new Ticket();
    }

    public function login($email, $password)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT * FROM users WHERE email=? AND role='buyer' AND is_active=1"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $this->id = $user['id'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'buyer';
            return true;
        }
        return false;
    }


    public function register($username, $email, $password)
    {
        $db = Database::getInstance()->getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare(
            "INSERT INTO users (username,email,password,role)
             VALUES (?,?,?, 'buyer')"
        );
        return $stmt->execute([$username, $email, $hash]);
    }

    public function buyTicket($match_id, $category, $seat_number)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "INSERT INTO tickets (match_id,buyer_id,category,seat_number)
             VALUES (?,?,?,?)"
        );

        if ($stmt->execute([$match_id, $this->id, $category, $seat_number])) {
            return $db->lastInsertId();
        }
        return false;
    }

    public function getTicketHistory()
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT t.*, m.date_match, m.venue,
                   t1.name AS team1_name, t2.name AS team2_name,
                   c.comment
            FROM tickets t
            JOIN matches m ON t.match_id = m.id
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            LEFT JOIN comments c
                ON c.match_id = m.id AND c.buyer_id = t.buyer_id
            WHERE t.buyer_id = ?
        ");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leaveComment($match_id, $comment)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "INSERT INTO comments (match_id,buyer_id,comment)
             VALUES (?,?,?)"
        );
        return $stmt->execute([$match_id, $this->id, $comment]);
    }

    public function generateTicketPDF($ticketId)
    {
        return $this->ticket->generatePDF($ticketId);
    }
    public static function getById(int $id): ?array
    {
        $conn = Database::getInstance()->getConnection();
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role='buyer'");
        $stmt->execute([$id]);
        $buyer = $stmt->fetch(PDO::FETCH_ASSOC);
        return $buyer ?: null;
    }


    public function countTicketsForMatch($match_id): int
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM tickets WHERE buyer_id=? AND match_id=?"
        );
        $stmt->execute([$this->id, $match_id]);
        return (int)$stmt->fetchColumn();
    }
}
