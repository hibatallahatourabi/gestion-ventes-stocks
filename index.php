<?php
session_start();
require_once 'classes/Utilisateur.php';

// si l'utilisateur est deja connecte, rediriger vers son dashboard
if (isset($_SESSION['utilisateur'])) {
    $role = $_SESSION['utilisateur']['role'];
    header("Location: pages/" . $role . "/dashboard.php");
    exit();
}

// traitement du formulaire de connexion
$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mdp   = $_POST['mdp']   ?? '';

    $utilisateur = Utilisateur::seConnecter($email, $mdp);

    if ($utilisateur) {
        // stocker les infos dans la session
        $_SESSION['utilisateur'] = $utilisateur;

        // rediriger selon le role
        $role = $utilisateur['role'];
        header("Location: pages/" . $role . "/dashboard.php");
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Ventes & Stocks</title>
</head>
<body>

    <h2>Connexion</h2>

    <?php if ($erreur): ?>
        <p style="color:red;"><?= $erreur ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Email :</label>
        <input type="email" name="email" required>
        <br>
        <label>Mot de passe :</label>
        <input type="password" name="mdp" required>
        <br>
        <button type="submit">Se connecter</button>
    </form>

</body>
</html>
