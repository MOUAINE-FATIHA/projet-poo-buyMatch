<?php
session_start();
require_once '../classes/Match.php';

$match = MatchGame::getById($_GET['id']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détails du Match</title>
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #1b3f65;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #1b3f65;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .btn:hover {
            background: #032d5a;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2><?= htmlspecialchars($match['team1_name']) ?> vs <?= htmlspecialchars($match['team2_name']) ?></h2>
        <p><strong>Date :</strong> <?= date('d/m/Y H:i', strtotime($match['date_match'])) ?></p>
        <p><strong>Lieu :</strong> <?= htmlspecialchars($match['venue']) ?></p>
        <p>Catégorie 1 : <?= $match['category1_price'] ?> MAD</p>
        <p>Catégorie 2 : <?= $match['category2_price'] ?> MAD</p>
        <p>Catégorie 3 : <?= $match['category3_price'] ?> MAD</p>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <a class="btn" href="register.php?redirect=<?= $match['id'] ?>">S'inscrire pour acheter un billet</a>
        <?php elseif ($_SESSION['role'] === 'buyer'): ?>
            <a class="btn" href="purchase_ticket.php?id=<?= $match['id'] ?>">Acheter un billet</a>
        <?php endif; ?>

        <p style="margin-top:15px;"><a href="../index.php">← Retour à l'accueil</a></p>
    </div>

</body>

</html>