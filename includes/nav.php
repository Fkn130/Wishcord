<nav>
    <ul>
        <a href="../index.php">Accueil</a>
        <?php if (isset($_SESSION['id_utili'])): ?>
            <a href="../salon/salon.php">Salon</a>
            <a href="../messages_prives/message_prive.php">Messages privés</a>
            <a href="../auth/deconnexion.php">Déconnexion</a>
        <?php else: ?>
            <a href="../auth/page_connexion.php">Connexion</a>
        <?php endif; ?>
    </ul>
</nav>
