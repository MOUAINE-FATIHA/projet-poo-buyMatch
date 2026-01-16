<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

function sendTicketByEmail($toEmail, $ticketPath, $matchInfo) {
    $mail = new PHPMailer(true);

    try {
        // Configuration SMTP
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = '28bcbbfb934ad8';
        $mail->Password = '15c2f1a42b41eb';
        $mail->SMTPSecure = 'tls';
        $mail->Port =2525;

        // Destinataire et expéditeur
        $mail->setFrom('no-reply@example.com', 'BuyMatch');
        $mail->addAddress($toEmail);

        // Sujet et contenu
        $mail->Subject = 'Votre billet pour le match';
        $mail->Body = "Bonjour,\n\nVoici le billet de match:\n\n"
                    . "Match: {$matchInfo['team1']} vs {$matchInfo['team2']}\n"
                    . "Date: {$matchInfo['date_match']}\n"
                    . "Lieu: {$matchInfo['venue']}\n"
                    . "Categorie: {$matchInfo['category']}\n"
                    . "Place: {$matchInfo['seat_number']}\n\n"
                    . "Le billet est attachee en PDF.\n\nMerci de votre achat.";

        // Ajouter le PDF en pièce jointe
        $mail->addAttachment($ticketPath);

        // Envoyer
        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Erreur PHPMailer: " . $mail->ErrorInfo);
        return false;
    }
}
