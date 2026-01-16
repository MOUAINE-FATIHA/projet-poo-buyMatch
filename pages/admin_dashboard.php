<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Match.php';
require_once '../classes/Comment.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$admin = new Admin($_SESSION['user_id'], '', '', '', 'admin');

if (isset($_GET['toggle_user'])) {
    $id = intval($_GET['toggle_user']);
    $status = intval($_GET['status']);
    $admin->toggleUserStatus($id, $status);
    header("Location: admin_dashboard.php");
    exit;
}
if (isset($_GET['validate_match'])) {
    $id = intval($_GET['validate_match']);
    $status = $_GET['status'];
    $admin->validateMatch($id, $status);
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_GET['delete_comment'])) {
    Comment::delete(intval($_GET['delete_comment']));
    header("Location: admin_dashboard.php");
    exit;
}
if (isset($_GET['ignore_comment'])) {
    Comment::ignoreReport(intval($_GET['ignore_comment']));
    header("Location: admin_dashboard.php");
    exit;
}

$users = $admin->getAllUsers();
$pending_matches = $admin->getPendingMatches();

foreach ($pending_matches as &$m) {
    $db = Database::getInstance()->getConnection();
 
    $stmt = $db->prepare("SELECT username FROM users WHERE id=?");
    $stmt->execute([$m['organizer_id']]);
    $m['organizer_name'] = $stmt->fetchColumn();
   
    $stmt = $db->prepare("SELECT name FROM teams WHERE id=?");
    $stmt->execute([$m['team1_id']]);
    $m['team1_name'] = $stmt->fetchColumn();
    $stmt = $db->prepare("SELECT name FROM teams WHERE id=?");
    $stmt->execute([$m['team2_id']]);
    $m['team2_name'] = $stmt->fetchColumn();
}

$stats = $admin->getGlobalStats();
$comments = Comment::getReported();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        header {
            background: #1b3f65ff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 20px auto;
        }

        section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #1b3f65ff;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button.approve {
            background: #28a745;
            color: white;
        }

        button.reject {
            background: #dc3545;
            color: white;
        }

        button.toggle {
            background: #007bff;
            color: white;
        }
    </style>
</head>

<body>

    <header>
        <h1>Dashboard Administrateur</h1>
        <p>Connecté en tant qu'Admin  <a href="logout.php" style="color:#d2a812;">Déconnexion</a></p>
    </header>

    <div class="container">

        
        <section>
            <h2>Gestion des utilisateurs</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['role']) ?></td>
                        <td><?= $u['is_active'] ? 'Actif' : 'Désactivé' ?></td>
                        <td>
                            <a href="?toggle_user=<?= $u['id'] ?>&status=<?= $u['is_active'] ? 0 : 1 ?>">
                                <button class="toggle"><?= $u['is_active'] ? 'Désactiver' : 'Activer' ?></button></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <section>
            <h2>Demandes de matchs</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Organisateur</th>
                    <th>Équipes</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($pending_matches as $m): ?>
                    <tr>
                        <td><?= $m['id'] ?></td>
                        <td><?= htmlspecialchars($m['organizer_name']) ?></td>
                        <td><?= htmlspecialchars($m['team1_name']) ?> vs <?= htmlspecialchars($m['team2_name']) ?></td>
                        <td><?= $m['date_match'] ?></td>
                        <td><?= htmlspecialchars($m['venue']) ?></td>
                        <td>
                            <a href="?validate_match=<?= $m['id'] ?>&status=approved"><button class="approve">Accepter</button></a>
                            <a href="?validate_match=<?= $m['id'] ?>&status=rejected"><button class="reject">Refuser</button></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <section>
            <h2>Statistiques globales</h2>
            <p>Total utilisateurs : <?= $stats['total_users'] ?></p>
            <p>Total matchs approuvés : <?= $stats['total_matches'] ?></p>
            <p>Total billets vendus : <?= $stats['total_tickets'] ?></p>
            <p>Chiffre d'affaires : <?= $stats['revenue'] ?? 0 ?> MAD</p>
        </section>

        <section>
            <h2>Commentaires signalés</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Match</th>
                    <th>Commentaire</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($comments as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['username']) ?></td>
                        <td><?= $c['match_id'] ?></td>
                        <td><?= htmlspecialchars($c['comment']) ?></td>
                        <td>
                            <a href="?delete_comment=<?= $c['id'] ?>"><button class="reject">Supprimer</button></a>
                            <a href="?ignore_comment=<?= $c['id'] ?>"><button class="toggle">Ignorer</button></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

    </div>
</body>

</html>