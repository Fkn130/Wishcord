<?php
session_start();
require_once '../config/bdd.php';

/*- 1. Vérifier si l'utilisateur est bien connecté
if (!isset($_SESSION['id_utili'])) {
    header('Location: ../auth/page_connexion.php');
    exit();
}*/
$id_utili        = $_SESSION['id_utili'];
$pseudo_connecte = $_SESSION['pseudo'] ?? '';
// envoie des messages dans un salon
$req = $pdo->prepare('SELECT e.identifiant AS expediteur, d.identifiant AS destinataire, m.contenu AS texte
                      FROM Message m
                      JOIN Utilisateur e ON e.id_utili = m.id_expediteur
                      JOIN Utilisateur d ON d.id_utili = m.id_destinataire
                      WHERE m.id_expediteur = ? OR m.id_destinataire = ?
                      ORDER BY m.date_envoi');
$req->execute([$id_utili, $id_utili]);
$salon = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <title>Discord de Wish</title>
</head>
<body>
    <?php require_once '../includes/nav.php'; ?>

    <h1>Salon</h1>
    <p>user :  <strong><?php echo htmlspecialchars($pseudo_connecte); ?></strong></p>

    <!-- afficher le salon -->
    <div id="sl-box">
        <h3>salon :</h3>
        <?php foreach ($salon as $sl): ?>
            <p>
                <strong>De <?php echo htmlspecialchars($sl['expediteur']); ?> <strong>
                <?php echo htmlspecialchars($sl['texte']); ?>
            </p>
        <?php endforeach; ?>
    </div>

    <br><hr><br>

    <!-- Formulaire d'envoi d'un salon -->
    <form action="send_message.php" method="POST">
        <label for="destinataire">choisir une personne du salon:</label>
        <select name="destinataire" id="destinataire" required>
            <option value="">utilisateur</option>
            <?php foreach ($utilisateurs as $user): ?>
                <option value="<?php echo $user['id_utili']; ?>">
                    <?php echo htmlspecialchars($user['identifiant']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br>
        <br>

        <input type="text" name="message" placeholder="message..." required />
        <button type="submit">Envoyer</button>
    </form>

        <br>
        <br>
        <br>
        <br>
        
    <!-- Formulaire de réponse dans d'un salon -->
    <form action="send_message.php" method="POST">
        <label for="destinataire">choisir une personne du salon:</label>
        <select name="destinataire" id="destinataire" required>
            <option value="">utilisateur</option>
            <?php foreach ($utilisateurs as $user): ?>
                <option value="<?php echo $user['id_utili']; ?>">
                    <?php echo htmlspecialchars($user['identifiant']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br>
        <br>

        <input type="text" name="message" placeholder="message..." required />
        <button type="submit">Repondre</button>
    </form>
</body>
</html>
