<?php
session_start();
require_once '../classes/Buyer.php';

$message = '';
$messageClass = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buyer = new Buyer(0,'','','','buyer');
    if($buyer->register($_POST['username'], $_POST['email'], $_POST['password'])) {
        $message = "Inscription réussie ! Vous pouvez vous connecter.";
        $messageClass = "success";
    } else {
        $message = "Erreur : Email déjà utilisé ou autre problème.";
        $messageClass = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - BuyMatch</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #1b3f65ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 35px;
            width: 360px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.15);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #1b3f65ff;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #aaa;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border: none;
            background: #1b3f65ff;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #032d5aff;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .success {
            color: green;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .link {
            margin-top: 12px;
            font-size: 14px;
        }

        a {
            text-decoration: none;
            color: #d2a812;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Créer un compte</h2>

    <?php if($message) echo "<div class='$messageClass'>$message</div>"; ?>

    <form method="POST">
        <input name="username" placeholder="Nom d'utilisateur" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button>Inscription</button>
    </form>

    <div class="link">
        Déjà inscrit ? <a href="login.php">Connectez-vous</a>
    </div>
</div>
</body>
</html>
