<?php
session_start();
require_once 'classes/Match.php';
$matches = MatchGame::getAllApproved();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>BuyMatch</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
        }

        .navbar {
            background: #1b3f65;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 10px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .matches-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .match-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .match-card h3 {
            color: #1b3f65;
        }

        .match-card a {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #1b3f65;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .match-card a:hover {
            background: #032d5a;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo"><strong>BuyMatch</strong></div>
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'buyer'): ?>
                Connecté en tant que <strong>Buyer</strong>  
                <a href="pages/logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="pages/register.php">Inscription</a>  
                <a href="pages/login.php">Connexion</a>
            <?php endif; ?>
        </div>
    </div>

    <h1 style="text-align:center; color:#1b3f65;">Matchs Disponibles</h1>

    <div class="matches-container">
        <?php foreach ($matches as $m): ?>
            <div class="match-card">
                <h3><?= htmlspecialchars($m['team1_name']) ?> vs <?= htmlspecialchars($m['team2_name']) ?></h3>
                <p><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($m['date_match'])) ?></p>
                <p><strong>Lieu:</strong> <?= htmlspecialchars($m['venue']) ?></p>
                <p><strong>Prix Catégorie 1:</strong> <?= $m['category1_price'] ?> MAD</p>
                <a href="pages/match_details.php?id=<?= $m['id'] ?>">Voir Détails</a>
            </div>
        <?php endforeach; ?>
    </div>

</body>

</html>