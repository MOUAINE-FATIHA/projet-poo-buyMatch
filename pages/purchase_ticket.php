<?php
session_start();
require_once '../classes/Match.php';
require_once '../classes/Buyer.php';
require_once '../classes/Ticket.php';
require_once 'mailer.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: ../index.php");
    exit;
}

$match = MatchGame::getById($_GET['id']);
if (!$match) {
    echo "Match introuvable";
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $buyer = new Buyer($_SESSION['user_id'], '', '', '', 'buyer');
    $ticketObj = new Ticket();

    if ($buyer->countTicketsForMatch($_GET['id']) >= 4) {
        $message = "Vous avez atteint la limite de 4 billets pour ce match.";
    } elseif ($ticketObj->seatTaken($_GET['id'], $_POST['seat_number'])) {
        $message = "Cette place est déjà réservée.";
    } else {
        // Acheter billet
        $ticketId = $buyer->buyTicket($_GET['id'], $_POST['category'], $_POST['seat_number']);
        if ($ticketId) {
            // Générer PDF
            $ticketPath = $buyer->generateTicketPDF($ticketId);

            // Récupérer email du buyer depuis DB
            $buyerInfo = Buyer::getById($_SESSION['user_id']); 
            $toEmail = $buyerInfo['email'];

            // Infos match pour email
            $matchInfo = [
                'team1' => $match['team1_name'],
                'team2' => $match['team2_name'],
                'date_match' => $match['date_match'],
                'venue' => $match['venue'],
                'category' => $_POST['category'],
                'seat_number' => $_POST['seat_number']
            ];

            // Envoyer le ticket par email
            if (sendTicketByEmail($toEmail, $ticketPath, $matchInfo)) {
                $message = "Billet acheté et envoyé par email avec succès !";
            } else {
                $message = "Billet acheté mais impossible d'envoyer l'email.";
            }
        } else {
            $message = "Erreur lors de l'achat.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Acheter Billet</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h2,
        h3 {
            color: #1b3f65;
        }

        form {
            margin-top: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type=number],
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background: #1b3f65;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #032d5a;
        }

        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        a {
            text-decoration: none;
            color: #1b3f65;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Acheter un billet</h2>
        <h3><?= htmlspecialchars($match['team1_name']) ?> vs <?= htmlspecialchars($match['team2_name']) ?></h3>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, '') !== false ? 'success' : 'error' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>Catégorie</label>
            <select name="category" required>
                <?php if ($match['category1_price']): ?>
                    <option value="1">Catégorie 1 - <?= $match['category1_price'] ?> MAD</option>
                <?php endif; ?>
                <?php if ($match['category2_price']): ?>
                    <option value="2">Catégorie 2 - <?= $match['category2_price'] ?> MAD</option>
                <?php endif; ?>
                <?php if ($match['category3_price']): ?>
                    <option value="3">Catégorie 3 - <?= $match['category3_price'] ?> MAD</option>
                <?php endif; ?>
            </select>

            <label>Numéro de place</label>
            <input type="number" name="seat_number" min="1" max="<?= $match['total_seats'] ?>" required>

            <button type="submit">Acheter</button>
        </form>

        <a href="buyer_dashboard.php" style="display:inline-block; margin-top:15px;">⬅ Retour au dashboard</a>
    </div>

</body>

</html>