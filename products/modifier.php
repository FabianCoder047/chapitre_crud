<?php
// ============================================================
//  PRODUITS — UPDATE (Modifier)
//  Opération CRUD : U
// ============================================================
require_once '../config/database.php';

$erreurs = [];
$conn    = getConnexion();

//Récupération de l'ID du produit à modifier
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: lister.php");
    exit();
}

// ── Charger le produit actuel ─────────────────────────────────
$stmt = $conn->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produit = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$produit) {
    header("Location: lister.php?msg=Produit introuvable");
    exit();
}

$nom          = $produit['nom'];
$description  = $produit['description'];
$prix         = $produit['prix'];
$stock        = $produit['stock'];
$categorie_id = $produit['categorie_id'];

// ── Traitement POST (UPDATE) ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom          = trim($_POST['nom'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $prix         = (float)($_POST['prix'] ?? 0);
    $stock        = (int)($_POST['stock'] ?? 0);
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);

    if (empty($nom))        $erreurs[] = "Le nom est obligatoire.";
    if ($prix <= 0)         $erreurs[] = "Le prix doit être > 0.";
    if ($categorie_id <= 0) $erreurs[] = "Choisissez une catégorie.";

    if (empty($erreurs)) {
        $stmt = $conn->prepare(
            "UPDATE produits
             SET nom = ?, description = ?, prix = ?, stock = ?, categorie_id = ?
             WHERE id = ?"
        );
        // "ssdiii" = string, string, double, int, int, int
        $stmt->bind_param("ssdiii", $nom, $description, $prix, $stock, $categorie_id, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: lister.php?msg=Produit modifié avec succès");
            exit();
        } else {
            $erreurs[] = "Erreur SQL : " . $stmt->error;
        }
        $stmt->close();
    }
}
// ─────────────────────────────────────────────────────────────

$categories = $conn->query("SELECT id, nom FROM categories ORDER BY nom");
$conn->close();

require_once '../includes/header.php';
?>

<section class="page">
    <div class="page-header">
        <h1>✏️ Modifier le Produit #<?= $id ?></h1>
        <a href="lister.php" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-error">
            <?php foreach ($erreurs as $e): ?>
                <p>❌ <?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form action="modifier.php?id=<?= $id ?>" method="POST">

            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom <span class="required">*</span></label>
                    <input type="text" id="nom" name="nom"
                           value="<?= htmlspecialchars($nom) ?>" required>
                </div>
                <div class="form-group">
                    <label for="categorie_id">Catégorie <span class="required">*</span></label>
                    <select id="categorie_id" name="categorie_id" required>
                        <?php while ($c = $categories->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= ($categorie_id == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nom']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"
                          rows="3"><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="prix">Prix (FCFA) <span class="required">*</span></label>
                    <input type="number" id="prix" name="prix"
                           value="<?= $prix ?>" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock"
                           value="<?= $stock ?>" min="0">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
                <a href="lister.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
