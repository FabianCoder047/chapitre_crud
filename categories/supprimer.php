<?php
// ============================================================
//  CATÉGORIES — DELETE (Supprimer)
//  Opération CRUD : D
// ============================================================
require_once '../config/database.php';

// Récupération et validation de l'ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: lister.php");
    exit();
}

$conn = getConnexion();

// ── Requête DELETE préparée ───────────────────────────────────
// Grâce à ON DELETE CASCADE dans la BDD,
// les produits liés seront AUSSI supprimés automatiquement.
$stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);   // "i" = integer

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $msg = "Catégorie supprimée avec succès (et ses produits associés).";
    } else {
        $msg = "Catégorie introuvable.";
    }
} else {
    $msg = "Erreur lors de la suppression : " . $stmt->error;
}
// ─────────────────────────────────────────────────────────────

$stmt->close();
$conn->close();

// Redirection vers la liste avec message
header("Location: lister.php?msg=" . urlencode($msg));
exit();
?>
