<?php
session_start();
require_once '../classes/Buyer.php';
require_once '../classes/Match.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: login.php");
    exit;
}

$buyer = new Buyer($_SESSION['user_id'], '', '', '', 'buyer');
$matches = MatchGame::getAllApproved();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Acheteur</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            margin: 0;
        }

        header {
            background: #1b3f65;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 90%;
            margin: 20px auto;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            color: #1b3f65;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #1b3f65;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #032d5a;
        }

        .top-links {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <header>
        <h1>Dashboard Acheteur</h1>
        <p>
            Bienvenue
            <a href="my_tickets.php" style="color:#d2a812;">Mes billets</a>
            <a href="logout.php" style="color:#d2a812;">Déconnexion</a>
        </p>
    </header>

    <div class="container">

        <div class="top-links">
            <h2>Matchs disponibles</h2>
        </div>

        <?php foreach ($matches as $m): ?>
            <div class="card">
                <h3><?= htmlspecialchars($m['team1_name']) ?> vs <?= htmlspecialchars($m['team2_name']) ?></h3>
                <p>Date : <?= date('d/m/Y H:i', strtotime($m['date_match'])) ?></p>
                <p>Lieu : <?= htmlspecialchars($m['venue']) ?></p>
                <a class="btn" href="purchase_ticket.php?id=<?= $m['id'] ?>">Acheter un billet</a>
            </div>
        <?php endforeach; ?>

    </div>
</body>

</html>