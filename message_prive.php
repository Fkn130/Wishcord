<?php
session_start();

/* 1. Vérifier si l'utilisateur est connecter ou non 
if (!isset($_SESSION['id_utili'])) {
    header('Location: ../Authentification/connexion.php');
    exit();
}*/

$pseudo_connecte = $_SESSION['pseudo'] ?? '';

// 2. Charger la liste des utilisateurs pour pouvoir choisir le destinataire a qui envoyé le message
$fichier_users = '../Authentification/Utilisateurs.json';
$utilisateurs = file_exists($fichier_users) ? json_decode(file_get_contents($fichier_users), true) : [];

// 3. Charger les messages privés
$fichier_mp = 'log_mp.json';
$messages_prives = file_exists($fichier_mp) ? json_decode(file_get_contents($fichier_mp), true) : [];
?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <title>Discord de Wish</title>
</head>
<body>

    <h1>Messages Privés</h1>
    <p>Connecté en tant que : <strong><?php echo htmlspecialchars($pseudo_connecte); ?></strong></p>

    <div id="mp-box">
        <h3>Vos discussions chiffrées :</h3>
        <?php if (empty($messages_prives)): ?>
            <p>Aucun message privé pour le moment.</p>
        <?php else: ?>
            <?php foreach ($messages_prives as $mp): ?>
                <?php
                // Recomposer la clé partagée entre l'expéditeur et le destinataire pour déchiffrer
                $cleExp = $clesPubliques[$mp['id_utili']] ?? '';
                $cleDest = $clesPubliques[$mp['id_utili_1']] ?? '';
                $clePartagee = genererClePartagee($cleExp, $cleDest);
                $texteClair = dechiffrerMessage($mp['contenu_chiffre'], $clePartagee);
                ?>
                <p>
                    <small>[<?= htmlspecialchars($mp['date_envoi']) ?>]</small>
                    <strong>[De <?= htmlspecialchars($mp['nom_expediteur']) ?> à <?= htmlspecialchars($mp['nom_destinataire']) ?>] :</strong>
                    <?= htmlspecialchars($texteClair) ?>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <hr>

    <!-- Formulaire unique d'envoi et de réponse -->
    <form action="envoie_message_prive.php" method="POST">
        <label for="destinataire">Envoyer / Répondre à :</label>
        <select name="destinataire" id="destinataire" required>
            <option value="">-- Choisir un utilisateur --</option>
            <?php foreach ($utilisateurs as $user): ?>
                <option value="<?= $user['id_utili'] ?>">
                    <?= htmlspecialchars($user['identifiant']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>
        <input type="text" name="message" placeholder="Votre message privé..." required />
        <button type="submit">Envoyer</button>
    </form>
</body>
</html>