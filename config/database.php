<?php
// ============================================================
//  CONFIGURATION DE LA CONNEXION À LA BASE DE DONNÉES
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Modifier selon votre config
define('DB_PASS', 'fabio');            // Modifier selon votre config
define('DB_NAME', 'crud_boutique');

/**
 * Fonction de connexion à la base de données avec mysqli
 * Retourne l'objet de connexion ou arrête le script en cas d'erreur
 */
function getConnexion() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Vérification de la connexion
    if ($conn->connect_error) {
        die("❌ Erreur de connexion : " . $conn->connect_error);
    }

    // Encodage UTF-8 pour les caractères spéciaux
    $conn->set_charset("utf8");

    return $conn;
}
?>
