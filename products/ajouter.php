<?php
// ============================================================
//  PRODUITS — CREATE (Créer / Ajouter)
//  Opération CRUD : C
// ============================================================
require_once '../config/database.php';

$erreurs = [];
$nom = $description = '';
$prix = $stock = 0;
$categorie_id = 0;

// ── Traitement POST ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom          = trim($_POST['nom'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $prix         = (float)($_POST['prix'] ?? 0);
    $stock        = (int)($_POST['stock'] ?? 0);
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);

    // Validation
    if (empty($nom))          $erreurs[] = "Le nom du produit est obligatoire.";
    if ($prix <= 0)           $erreurs[] = "Le prix doit être supérieur à 0.";
    if ($stock < 0)           $erreurs[] = "Le stock ne peut pas être négatif.";
    if ($categorie_id <= 0)   $erreurs[] = "Veuillez choisir une catégorie.";

    if (empty($erreurs)) {
        $conn = getConnexion();

        // INSERT avec 5 paramètres : string, string, double, integer, integer
        $stmt = $conn->prepare(
            "INSERT INTO produits (nom, description, prix, stock, categorie_id)
             VALUES (?, ?, ?, ?, ?)"
        );
        // "ssdii" = string, string, double, int, int
        $stmt->bind_param("ssdii", $nom, $description, $prix, $stock, $categorie_id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: lister.php?msg=Produit ajouté avec succès");
            exit();
        } else {
            $erreurs[] = "Erreur SQL : " . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    }
}
// ─────────────────────────────────────────────────────────────

require_once '../includes/header.php';

// Charger les catégories pour le <select>
$conn = getConnexion();
$categories = $conn->query("SELECT id, nom FROM categories ORDER BY nom");
$conn->close();
?>

<section class="page">
    <div class="page-header">
        <h1>➕ Ajouter un Produit</h1>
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
        <form action="ajouter.php" method="POST">

            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom du produit <span class="required">*</span></label>
                    <input type="text" id="nom" name="nom"
                           value="<?= htmlspecialchars($nom) ?>"
                           placeholder="Ex: iPhone 15" maxlength="150" required>
                </div>

                <div class="form-group">
                    <label for="categorie_id">Catégorie <span class="required">*</span></label>
                    <select id="categorie_id" name="categorie_id" required>
                        <option value="">— Choisir une catégorie —</option>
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
                    <label for="stock">Stock initial</label>
                    <input type="number" id="stock" name="stock"
                           value="<?= $stock ?>" min="0">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="lister.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>

    <!-- Note pédagogique -->
    <div class="pedagogy-box">
        <h3>💡 Types de paramètres bind_param()</h3>
        <pre><code>// Correspondance des types :
// "i" = integer  (INT)
// "d" = double   (DECIMAL, FLOAT)
// "s" = string   (VARCHAR, TEXT)
// "b" = blob     (données binaires)

$stmt->bind_param("ssdii",
    $nom,          // s = string
    $description,  // s = string
    $prix,         // d = double
    $stock,        // i = integer
    $categorie_id  // i = integer
);</code></pre>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
