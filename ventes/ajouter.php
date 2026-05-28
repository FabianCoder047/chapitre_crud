<?php
require_once '../config/database.php';
// 
require_once '../includes/header.php';
$conn = getConnexion();
$erreurs = [];
$categorie_id = 0;
$produit_id   = 0;
$categories = $conn->query("SELECT id, nom FROM categories ORDER BY nom");
// Initialisation des champs
$stmt = $conn->prepare("SELECT id, nom FROM produits  ORDER BY nom");
$stmt->execute();
$produits = $stmt->get_result();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
$categorie_id = (int)$_POST['categorie_id'] ?? 0;
$produit_id   = (int)$_POST['produit_id'] ?? 0;


    // Validation
    if ($categorie_id <= 0) {
        $erreurs[] = "La catégorie est obligatoire.";
    }
    if ($produit_id <= 0) {
        $erreurs[] = "Le produit est obligatoire.";
    }

    // Si pas d'erreurs → INSERT en base
    if (empty($erreurs)) {
        $stmt = $conn->prepare(
            "INSERT INTO ventes (categorie_id, produit_id) VALUES (?, ?)"
        );
        $stmt->bind_param("ii", $categorie_id, $produit_id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: lister.php?msg=Vente ajoutée avec succès");
            exit();
        } else {
            $erreurs[] = "Erreur SQL : " . $stmt->error;
        }
        $stmt->close();
    }
    
}


?>
<section class="page">
    <div class="page-header">
        <h1>➕ Ajouter une vente</h1>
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
                <div class="form-group">
                    <label for="produit_id">Produit <span class="required">*</span></label>
                    <select id="produit_id" name="produit_id" required>
                        <option value="">— Choisir un produit —</option>
                        <?php while ($p = $produits->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= ($produit_id == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nom']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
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