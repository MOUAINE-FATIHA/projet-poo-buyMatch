<?php
require_once 'Database.php';
require_once __DIR__ . '/../vendor/autoload.php';


class Ticket
{

    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function generatePDF(int $ticketId): string
    {

        $sql = "
            SELECT t.*, 
                   m.date_match, m.venue,
                   t1.name AS team1, t2.name AS team2,
                   CASE 
                       WHEN t.category = 1 THEN m.category1_price
                       WHEN t.category = 2 THEN m.category2_price
                       WHEN t.category = 3 THEN m.category3_price
                   END AS price
            FROM tickets t
            JOIN matches m ON t.match_id = m.id
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            WHERE t.id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$ticketId]);
        $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$ticket) {
            throw new Exception("Ticket introuvable");
        }

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'Billet de Match'), 0, 1, 'C');

        $pdf->SetFont('Arial', '', 12);
        $pdf->Ln(5);
        $pdf->Cell(0, 8, "Match : " . iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $ticket['team1'])
            . " vs " . iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $ticket['team2']), 0, 1);
        $pdf->Cell(0, 8, "Date : " . $ticket['date_match'], 0, 1);
        $pdf->Cell(0, 8, "Lieu : " . iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $ticket['venue']), 0, 1);
        $pdf->Cell(0, 8, "Categorie : " . $ticket['category'], 0, 1);
        $pdf->Cell(0, 8, "Place : " . $ticket['seat_number'], 0, 1);
        $pdf->Cell(0, 8, "Prix : " . $ticket['price'] . " MAD", 0, 1);


        $path = __DIR__ . "/../tickets/ticket_{$ticketId}.pdf";
        $pdf->Output('F', $path);

        return $path;
    }

    public function seatTaken($match_id, $seat): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM tickets WHERE match_id=? AND seat_number=?"
        );
        $stmt->execute([$match_id, $seat]);
        return $stmt->fetchColumn() > 0;
    }
}
