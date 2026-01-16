<?php
session_start();
require_once '../classes/Buyer.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: login.php");
    exit;
}

$buyer = new Buyer($_SESSION['user_id'], '', '', '', 'buyer');
$tickets = $buyer->getTicketHistory();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes Billets</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        h2 {
            color: #1b3f65;
            text-align: center;
            margin-bottom: 20px;
        }

        .ticket {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .ticket strong {
            color: #1b3f65;
        }

        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background: #1b3f65;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 5px;
        }

        button:hover {
            background: #032d5a;
        }

        a {
            color: #1b3f65;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2> Mes Billets</h2>

        <?php if (empty($tickets)): ?>
            <p>Aucun billet acheté.</p>
        <?php endif; ?>

        <?php foreach ($tickets as $t): ?>
            <div class="ticket">
                <p>
                    <strong><?= htmlspecialchars($t['team1_name']) ?> vs <?= htmlspecialchars($t['team2_name']) ?></strong><br>
                    Date : <?= date('d/m/Y H:i', strtotime($t['date_match'])) ?><br>
                    Place : <?= $t['seat_number'] ?>
                </p>

                <?php if (strtotime($t['date_match']) < time() && empty($t['comment'])): ?>
                    <form method="POST" action="add_comment.php">
                        <input type="hidden" name="match_id" value="<?= $t['match_id'] ?>">
                        <textarea name="comment" required placeholder="Votre avis..."></textarea>
                        <button type="submit">Laisser un avis</button>
                    </form>
                <?php elseif (!empty($t['comment'])): ?>
                    <p><strong>Votre avis :</strong> <?= htmlspecialchars($t['comment']) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <a href="buyer_dashboard.php"> Retour au dashboard</a>
    </div>

</body>

</html>