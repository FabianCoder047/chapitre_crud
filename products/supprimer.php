<?php
// ============================================================
//  PRODUITS — DELETE (Supprimer)
//  Opération CRUD : D
// ============================================================
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: lister.php");
    exit();
}

$conn = getConnexion();

// ── Requête DELETE préparée ───────────────────────────────────
$stmt = $conn->prepare("DELETE FROM produits WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $msg = ($stmt->affected_rows > 0)
        ? "Produit supprimé avec succès."
        : "Produit introuvable.";
} else {
    $msg = "Erreur lors de la suppression : " . $stmt->error;
}
// ─────────────────────────────────────────────────────────────

$stmt->close();
$conn->close();

header("Location: lister.php?msg=" . urlencode($msg));
exit();
?>
