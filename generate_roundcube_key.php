<?php
// Script de génération de clé DES pour Roundcube
echo "<h2>Génération de clé DES Roundcube</h2>";

// Méthode 1 : Aléatoire simple
$key1 = substr(str_shuffle(
    '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+-='
), 0, 24);

// Méthode 2 : Plus sécurisée
$key2 = bin2hex(random_bytes(12));

// Méthode 3 : Base64
$key3 = substr(base64_encode(random_bytes(24)), 0, 24);

echo "<h3>Clé 1 (recommandée) :</h3>";
echo "<pre><code>\$config['des_key'] = '$key1';</code></pre>";

echo "<h3>Clé 2 (hexadécimal) :</h3>";
echo "<pre><code>\$config['des_key'] = '$key2';</code></pre>";

echo "<h3>Clé 3 (base64) :</h3>";
echo "<pre><code>\$config['des_key'] = '$key3';</code></pre>";

// Sauvegarder
file_put_contents('C:/xampp/roundcube_des_key.txt', 
    "Clé 1: $key1\nClé 2: $key2\nClé 3: $key3");

echo "<p>Clés sauvegardées dans : C:/xampp/roundcube_des_key.txt</p>";
?>