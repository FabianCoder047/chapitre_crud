<?php
// ============================================================
//  CATÉGORIES — READ (Lire / Lister)
//  Opération CRUD : R
// ============================================================
require_once '../config/database.php';
require_once '../includes/header.php';

$conn = getConnexion();

// ── Requête SELECT : récupérer toutes les catégories ─────────
// On joint aussi le nombre de produits de chaque catégorie
$sql = "SELECT c.id, c.nom, c.description, c.created_at,
               COUNT(p.id) AS nb_produits
        FROM categories c
        LEFT JOIN produits p ON p.categorie_id = c.id
        GROUP BY c.id
        ORDER BY c.id DESC";

$result = $conn->query($sql);
// ─────────────────────────────────────────────────────────────
?>

<section class="page">
    <div class="page-header">
        <h1>📂 Liste des Catégories</h1>
        <a href="ajouter.php" class="btn btn-primary">+ Nouvelle catégorie</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-info">Aucune catégorie trouvée. <a href="ajouter.php">Créez-en une !</a></div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Nb Produits</th>
                    <th>Date création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cat = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($cat['nom']) ?></strong></td>
                    <td><?= htmlspecialchars($cat['description']) ?></td>
                    <td>
                        <a href="../products/lister.php?categorie_id=<?= $cat['id'] ?>">
                            <?= $cat['nb_produits'] ?> produit(s)
                        </a>
                    </td>
                    <td><?= date('d/m/Y', strtotime($cat['created_at'])) ?></td>
                    <td class="actions">
                        <a href="modifier.php?id=<?= $cat['id'] ?>" class="btn btn-edit">✏️ Modifier</a>
                        <a href="supprimer.php?id=<?= $cat['id'] ?>"
                           class="btn btn-delete"
                           onclick="return confirm('Supprimer cette catégorie et TOUS ses produits ?')">
                           🗑️ Supprimer
                        </a>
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
