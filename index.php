<?php
/**
 * index.php — Point d'entrée de l'application
 * Gère la connexion et la redirection selon le rôle
 */

session_start();
require_once 'classes/Utilisateur.php';

// ── Déconnexion ──────────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit();
}

// ── Déjà connecté → redirection ──────────────────────────────
if (isset($_SESSION['utilisateur'])) {
    $role = $_SESSION['utilisateur']['role'];
    header('Location: pages/' . $role . '/dashboard.php');
    exit();
}

// ── Traitement du formulaire de connexion ────────────────────
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mdp']   ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $utilisateur = Utilisateur::seConnecter($email, $mdp);

        if ($utilisateur) {
            $_SESSION['utilisateur'] = $utilisateur;
            $role = $utilisateur['role'];
            header('Location: pages/' . $role . '/dashboard.php');
            exit();
        } else {
            $erreur = 'Email ou mot de passe incorrect.';
        }
    }
}

// ── Affichage de la vue login ────────────────────────────────
require_once 'views/auth/login.php';
