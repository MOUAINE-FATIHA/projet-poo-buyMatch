<?php
require_once 'Database.php';

class Comment {
    // Retourne tous les commentaires signalés
    public static function getReported() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("
            SELECT c.id, c.match_id, c.comment, u.username
            FROM comments c
            JOIN users u ON c.buyer_id = u.id
            WHERE c.reported = 1
            ORDER BY c.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Supprimer un commentaire
    public static function delete($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM comments WHERE id=?");
        return $stmt->execute([$id]);
    }

    // Marquer un commentaire comme non signalé
    public static function ignoreReport($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE comments SET reported=0 WHERE id=?");
        return $stmt->execute([$id]);
    }

    // Ajouter un commentaire (utile si tu veux créer un commentaire depuis PHP)
    public static function add($match_id, $buyer_id, $comment) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            INSERT INTO comments (match_id, buyer_id, comment)
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$match_id, $buyer_id, $comment]);
    }

    // Signaler un commentaire
    public static function report($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE comments SET reported=1 WHERE id=?");
        return $stmt->execute([$id]);
    }
}
