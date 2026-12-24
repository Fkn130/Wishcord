<?php
require_once '../config/bdd.php';
require_once '../includes/token.php';
$payload         = verif_token();
$id_utili        = $payload['id_utili'];
$pseudo_connecte = $payload['pseudo'];


$req = $pdo->prepare('SELECT id_utili, identifiant FROM Utilisateur WHERE id_utili != ?');
$req->execute([$id_utili]);
$utilisateurs = $req->fetchAll();


$req = $pdo->prepare('SELECT e.identifiant AS expediteur, d.identifiant AS destinataire, m.contenu AS texte
                      FROM Message m
                      JOIN Utilisateur e ON e.id_utili = m.id_expediteur
                      JOIN Utilisateur d ON d.id_utili = m.id_destinataire
                      WHERE m.id_expediteur = ? OR m.id_destinataire = ?
                      ORDER BY m.date_envoi');
$req->execute([$id_utili, $id_utili]);
$messages_prives = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <title>Discord de Wish</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-mp">
    <?php require_once '../includes/nav.php'; ?>

    <h1>Messages Privés</h1>
    <p>Connecté en tant que : <strong><?php echo htmlspecialchars($pseudo_connecte); ?></strong></p>


    <div id="mp-box">
        <h3>Vos discussions :</h3>
        <?php foreach ($messages_prives as $mp): ?>
            <p>
                <strong>[De <?php echo htmlspecialchars($mp['expediteur']); ?> à <?php echo htmlspecialchars($mp['destinataire']); ?>] :</strong>
                <?php echo htmlspecialchars($mp['texte']); ?>
            </p>
        <?php endforeach; ?>
    </div>

    <br><hr><br>


    <form action="send_mp.php" method="POST">
        <label for="destinataire">envoyer à</label>
        <select name="destinataire" id="destinataire" required>
            <option value="">choisir un utilisateur UwU</option>
            <?php foreach ($utilisateurs as $user): ?>
                <option value="<?php echo $user['id_utili']; ?>">
                    <?php echo htmlspecialchars($user['identifiant']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <input type="text" name="message" placeholder="Votre message privé..." required />
        <button type="submit">envoyer</button>
    </form>
</body>
</html>
