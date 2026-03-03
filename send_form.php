<?php

// ─── CORS Headers (si nécessaire) ──────────────────────────────────────────
header('Content-Type: text/plain; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// ─── Sécurité : Accepter uniquement les requêtes POST ──────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'error: Méthode non autorisée';
    exit;
}

// ─── Chargement PHPMailer ───────────────────────────────────────────────────
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

// ─── Récupération et nettoyage des données du formulaire ───────────────────
$nom       = trim(htmlspecialchars($_POST['nom']       ?? '', ENT_QUOTES, 'UTF-8'));
$telephone = trim(htmlspecialchars($_POST['telephone'] ?? '', ENT_QUOTES, 'UTF-8'));
$email     = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
$domaine   = trim(htmlspecialchars($_POST['domaine']   ?? '', ENT_QUOTES, 'UTF-8'));
$message   = trim(htmlspecialchars($_POST['message']   ?? '', ENT_QUOTES, 'UTF-8'));

// ─── Validation des champs obligatoires ────────────────────────────────────
if (empty($nom) || empty($telephone) || empty($email) || empty($domaine) || empty($message)) {
    http_response_code(400);
    echo 'error: Tous les champs obligatoires doivent être remplis';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'error: Adresse email invalide';
    exit;
}

// ─── Correspondance des domaines en français ───────────────────────────────
$domaines = [
    'civil'      => 'Droit Civil',
    'famille'    => 'Droit de la Famille',
    'affaires'   => 'Droit des Affaires',
    'immobilier' => 'Droit Immobilier',
    'travail'    => 'Droit du Travail',
    'penal'      => 'Droit Pénal',
];
$domaineLabel = $domaines[$domaine] ?? ucfirst($domaine);

// ─── Configuration PHPMailer ────────────────────────────────────────────────
$mail = new PHPMailer(true);

try {
    // Paramètres SMTP Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'landrytchamga@gmail.com';      // ← Votre adresse Gmail
    $mail->Password   = 'ghkktauznotaquqq';           // ← App Password Gmail (16 caractères)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    // Expéditeur et destinataire
    $mail->setFrom('landrytchamga@gmail.com', 'Cabinet Maître TAWET - Site Web');
    $mail->addAddress('landrytchamga@gmail.com', 'Cabinet Maître TAWET'); // ← Email de réception
    $mail->addReplyTo($email, $nom); // Permet de répondre directement au client

    // ─── Objet du mail ─────────────────────────────────────────────────────
    $mail->Subject = '📋 Nouveau RDV - ' . $domaineLabel . ' | ' . $nom;

    // ─── Corps du mail en HTML ─────────────────────────────────────────────
    $mail->isHTML(true);
    $mail->Body = '
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Georgia, serif; background: #f5f5f0; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: #1b3a4b; color: white; padding: 30px 40px; }
        .header h1 { margin: 0; font-size: 1.5rem; font-weight: 400; letter-spacing: 1px; }
        .header .gold { color: #d4af37; font-size: 0.85rem; letter-spacing: 3px; text-transform: uppercase; display: block; margin-bottom: 8px; }
        .body { padding: 40px; }
        .field { margin-bottom: 20px; border-bottom: 1px solid #f0f0f0; padding-bottom: 20px; }
        .field:last-child { border-bottom: none; }
        .label { font-size: 0.8rem; color: #999; text-transform: uppercase; letter-spacing: 2px; font-family: Arial, sans-serif; margin-bottom: 6px; }
        .value { font-size: 1rem; color: #2c3e50; line-height: 1.6; }
        .domaine-badge { display: inline-block; background: #2d5a4a; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-family: Arial, sans-serif; }
        .message-box { background: #f9f9f7; border-left: 3px solid #d4af37; padding: 15px 20px; border-radius: 4px; }
        .footer { background: #1b3a4b; color: rgba(255,255,255,0.5); padding: 20px 40px; font-size: 0.8rem; font-family: Arial, sans-serif; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="gold">Nouvelle Demande de Rendez-vous</span>
            <h1>Cabinet Maître TAWET</h1>
        </div>
        <div class="body">
            <div class="field">
                <div class="label">Nom complet</div>
                <div class="value"><strong>' . $nom . '</strong></div>
            </div>
            <div class="field">
                <div class="label">Téléphone</div>
                <div class="value"> ' . $telephone . '</div>
            </div>
            <div class="field">
                <div class="label">Email</div>
                <div class="value"><a href="mailto:' . $email . '" style="color: #2d5a4a;">' . $email . '</a></div>
            </div>
            <div class="field">
                <div class="label">Domaine juridique</div>
                <div class="value"><span class="domaine-badge">⚖️ ' . $domaineLabel . '</span></div>
            </div>
            <div class="field">
                <div class="label">Message du client</div>
                <div class="message-box">' . nl2br($message) . '</div>
            </div>
        </div>
        <div class="footer">
            Message reçu depuis le formulaire du site web du Cabinet Maître TAWET<br>
            Vous pouvez répondre directement à cet email pour contacter ' . $nom . '.
        </div>
    </div>
</body>
</html>';

    // Corps texte brut (fallback pour clients mail sans HTML)
    $mail->AltBody =
        "NOUVELLE DEMANDE DE RENDEZ-VOUS\n" .
        "================================\n\n" .
        "Nom       : {$nom}\n" .
        "Téléphone : {$telephone}\n" .
        "Email     : {$email}\n" .
        "Domaine   : {$domaineLabel}\n\n" .
        "Message :\n{$message}\n\n" .
        "--------------------------------\n" .
        "Reçu depuis le site web - Cabinet Maître TAWET";

    $mail->send();
    echo 'success';

} catch (Exception $e) {
    http_response_code(500);
    // En production, masquer les détails d'erreur sensibles
    echo 'error: ' . $mail->ErrorInfo;
}