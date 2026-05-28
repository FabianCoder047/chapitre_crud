<?php
// ============================================================
//  PRODUITS — READ (Lire / Lister)
//  Opération CRUD : R
// ============================================================
require_once '../config/database.php';
require_once '../includes/header.php';

$conn = getConnexion();

// ── Filtre par catégorie (optionnel via l'URL) ────────────────
$filtre_cat = isset($_GET['categorie_id']) ? (int)$_GET['categorie_id'] : 0;

// ── Requête SELECT avec JOIN ──────────────────────────────────
// On joint la table catégories pour afficher le nom de la catégorie
if ($filtre_cat > 0) {
    $stmt = $conn->prepare(
        "SELECT p.*, c.nom AS categorie_nom
         FROM produits p
         INNER JOIN categories c ON c.id = p.categorie_id
         WHERE p.categorie_id = ?
         ORDER BY p.id DESC"
    );
    $stmt->bind_param("i", $filtre_cat);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    // Nom de la catégorie filtrée
    $stmt2 = $conn->prepare("SELECT nom FROM categories WHERE id = ?");
    $stmt2->bind_param("i", $filtre_cat);
    $stmt2->execute();
    $cat_info = $stmt2->get_result()->fetch_assoc();
    $stmt2->close();
} else {
    $result = $conn->query(
        "SELECT p.*, c.nom AS categorie_nom
         FROM produits p
         INNER JOIN categories c ON c.id = p.categorie_id
         ORDER BY p.id DESC"
    );
}
// ─────────────────────────────────────────────────────────────

// Liste des catégories pour le filtre
$cats = $conn->query("SELECT id, nom FROM categories ORDER BY nom");
?>

<section class="page">
    <div class="page-header">
        <h1>📦 Liste des Produits
            <?php if ($filtre_cat > 0): ?>
                <small>— <?= htmlspecialchars($cat_info['nom'] ?? '') ?></small>
            <?php endif; ?>
        </h1>
        <a href="ajouter.php" class="btn btn-primary">+ Nouveau produit</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <!-- Filtre par catégorie -->
    <div class="filter-bar">
        <form method="GET" action="lister.php">
            <label>Filtrer par catégorie :</label>
            <select name="categorie_id" onchange="this.form.submit()">
                <option value="0">— Toutes les catégories —</option>
                <?php while ($c = $cats->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= ($filtre_cat == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['nom']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>
    </div>

    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-info">Aucun produit trouvé. <a href="ajouter.php">Ajoutez-en un !</a></div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Valeur stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($prod = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($prod['nom']) ?></strong>
                        <?php if ($prod['description']): ?>
                            <br><small><?= htmlspecialchars(substr($prod['description'], 0, 60)) ?>...</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge"><?= htmlspecialchars($prod['categorie_nom']) ?></span>
                    </td>
                    <td class="text-right"><?= number_format($prod['prix'], 0, ',', ' ') ?> F</td>
                    <td class="text-center <?= $prod['stock'] < 5 ? 'stock-low' : '' ?>">
                        <?= $prod['stock'] ?>
                    </td>
                    <td class="text-right">
                        <?= number_format($prod['prix'] * $prod['stock'], 0, ',', ' ') ?> F
                    </td>
                    <td class="actions">
                        <a href="modifier.php?id=<?= $prod['id'] ?>" class="btn btn-edit">✏️</a>
                        <a href="supprimer.php?id=<?= $prod['id'] ?>"
                           class="btn btn-delete"
                           onclick="return confirm('Supprimer ce produit ?')">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
