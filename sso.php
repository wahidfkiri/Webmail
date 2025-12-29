<?php
session_start();

// Charger Roundcube
define('RCMAIL_INSTALL', true);
require __DIR__ . '/program/include/iniset.php';
require __DIR__ . '/program/include/rcmail.php';

// Récupérer l’utilisateur Laravel depuis l’URL
$user_email = $_GET['user'] ?? null;
if (!$user_email) {
    die('No user provided');
}

// Si ton IMAP attend seulement le login (pas le domaine)
$imap_user = explode('@', $user_email)[0];

// Mot de passe factice pour SSO local
$imap_pass = 'DUMMY_PASS';

// Instancier Roundcube
$rcmail = rcmail::get_instance();

// Sélectionner le serveur IMAP par défaut
$storage_host = $rcmail->autoselect_host();

// Essayer de se connecter directement via IMAP
if ($rcmail->login($imap_user, $imap_pass, $storage_host, true)) {

    // Supprimer les sessions temporaires
    $rcmail->session->remove('temp');
    $rcmail->session->regenerate_id(false);

    // Envoyer le cookie d’authentification
    $rcmail->session->set_auth_cookie();

    // Journaliser la connexion
    $rcmail->log_login();

    // Plugins après login
    $redir = $rcmail->plugins->exec_hook('login_after', ['_task' => 'mail']);
    unset($redir['abort'], $redir['_err']);

    // Rediriger vers la boîte mail
    header('Location: ' . $rcmail->url($redir, true, false));
    exit;
}
else {
    // Login échoué
    $rcmail->output->show_message('loginfailed', 'warning');
    $rcmail->kill_session();
}
