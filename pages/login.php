<?php
session_start();
require_once '../classes/Buyer.php';
require_once '../classes/Organizer.php';
require_once '../classes/Admin.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Instancier selon le rôle
    if ($role === 'buyer') {
        $user = new Buyer(0, '', '', '', 'buyer');
    } elseif ($role === 'organizer') {
        $user = new Organizer(0, '', '', '', 'organizer');
    } else {
        $user = new Admin(0, '', '', '', 'admin');
    }

    // Vérification login
    if ($user->login($email, $password)) {
        // Login ok, l'objet $user a mis $_SESSION['user_id'] et $_SESSION['role']
        switch ($role) {
            case 'buyer':
                header("Location: buyer_dashboard.php");
                exit;
            case 'organizer':
                header("Location: organizer_dashboard.php");
                exit;
            case 'admin':
                header("Location: admin_dashboard.php");
                exit;
        }
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion - BuyMatch</title>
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
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #1b3f65ff;
        }

        input,
        select {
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
        <h2>Connexion</h2>

        <?php if ($error) echo "<div class='error'>$error</div>"; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>

            <select name="role" required>
                <option value="buyer">Acheteur</option>
                <option value="organizer">Organisateur</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Connexion</button>
        </form>

        <div class="link">
            Pas encore inscrit ? <a href="register.php">Créer un compte</a>
        </div>
    </div>
</body>

</html>