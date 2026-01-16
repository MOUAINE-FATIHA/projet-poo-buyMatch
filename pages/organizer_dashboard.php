<?php
session_start();
require_once '../classes/Organizer.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organizer') {
    header("Location: login.php");
    exit;
}

$org = new Organizer($_SESSION['user_id'], '', '', '', 'organizer');

$success_msg = '';
$error_msg = '';
$comments = []; 
//creation de matche
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_match'])) {
    $team1 = $_POST['team1'];
    $team2 = $_POST['team2'];
    $date = $_POST['date_match'];
    $venue = $_POST['venue'];
    $price1 = $_POST['category1_price'];
    $price2 = $_POST['category2_price'] ?? 0;
    $price3 = $_POST['category3_price'] ?? 0;
    $seats  = $_POST['total_seats'] ?? 2000;

    if ($org->createMatch($_SESSION['user_id'], $team1, $team2, $date, $venue, $price1, $price2, $price3, $seats)) {
        $success_msg = "Match créé avec succès et envoyé pour validation par l'administrateur !";
    } else {
        $error_msg = "Erreur lors de la création du match.";
    }
}
$stats = $org->getStats();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Organisateur - BuyMatch</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #1b3f65;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
        }

        header a {
            color: #d2a812;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #1b3f65;
            margin-bottom: 15px;
        }

        form input,
        form button {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        form button {
            background: #1b3f65;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        form button:hover {
            background: #032d5a;
        }

        .success {
            color: green;
            margin-bottom: 10px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 40px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .stats div {
            background: #e8f0fe;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }

        .comments {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }

        .comments p {
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
    </style>
</head>

<body>
    <header>
        <h1>Dashboard Organisateur</h1>
        <div>
            Connecté en tant que <strong>Organisateur</strong> |
            <a href="logout.php">Déconnexion</a>
        </div>
    </header>

    <div class="container">
        <?php if ($success_msg) echo "<p class='success'>$success_msg</p>"; ?>
        <?php if ($error_msg) echo "<p class='error'>$error_msg</p>"; ?>

        <div class="section">
            <h2>Créer un nouveau matche</h2>
            <form method="POST">
                <select name="team1" required>
                    <option value="">choisir un équipe</option>
                    <option value="1">Équipe 1</option>
                    <option value="2">Équipe 2</option>
                    <option value="3">Équipe 3</option>
                </select>

                <select name="team2" required>
                    <option value="">choisir un équipe</option>
                    <option value="1">Équipe 1</option>
                    <option value="2">Équipe 2</option>
                    <option value="3">Équipe 3</option>
                </select>

                <input type="datetime-local" name="date_match" required>
                <input name="venue" placeholder="Lieu" required>
                <input type="number" name="category1_price" placeholder="Prix Catégorie 1" required>
                <input type="number" name="category2_price" placeholder="Prix Catégorie 2">
                <input type="number" name="category3_price" placeholder="Prix Catégorie 3">
                <input type="number" name="total_seats" placeholder="Nombre de places max (2000 par défaut)">
                <button type="submit" name="create_match">Créer Match</button>
            </form>

        </div>
        <div class="section">
            <h2>Statistiques des matchs</h2>
            <div class="stats">
                <?php foreach ($stats as $s): ?>
                    <div>
                        <h3><?= htmlspecialchars($s['venue']) ?></h3>
                        <p>Billets vendus : <?= $s['tickets_sold'] ?></p>
                        <p>Chiffre d'affaires : <?= $s['revenue'] ?> MAD</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="section">
            <h2>Commentaires / Avis</h2>
            <div class="comments">
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $c): ?>
                        <p><strong><?= htmlspecialchars($c['username']) ?> :</strong> <?= htmlspecialchars($c['comment']) ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Aucun commentaire pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

</body>

</html>