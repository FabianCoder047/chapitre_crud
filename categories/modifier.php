<?php
// ============================================================
//  CATÉGORIES — UPDATE (Modifier)
//  Opération CRUD : U
// ============================================================
require_once '../config/database.php';

$erreurs = [];
$conn    = getConnexion();

// ── 1. Récupération de l'ID depuis l'URL ─────────────────────
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: lister.php");
    exit();
}

// ── 2. Chargement des données actuelles (SELECT) ─────────────
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);   // "i" = integer
$stmt->execute();
$result  = $stmt->get_result();
$categorie = $result->fetch_assoc();
$stmt->close();

if (!$categorie) {
    header("Location: lister.php?msg=Catégorie introuvable");
    exit();
}

// Initialisation des champs avec les valeurs existantes
$nom         = $categorie['nom'];
$description = $categorie['description'];

// ── 3. Traitement du formulaire POST (UPDATE) ─────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validation
    if (empty($nom)) {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if (empty($erreurs)) {
        // Requête UPDATE préparée
        $stmt = $conn->prepare(
            "UPDATE categories SET nom = ?, description = ? WHERE id = ?"
        );
        // "ssi" = string, string, integer
        $stmt->bind_param("ssi", $nom, $description, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: lister.php?msg=Catégorie modifiée avec succès");
            exit();
        } else {
            $erreurs[] = "Erreur SQL : " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
require_once '../includes/header.php';
?>

<section class="page">
    <div class="page-header">
        <h1>✏️ Modifier la Catégorie #<?= $id ?></h1>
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
        <!-- action="" = envoie vers le même fichier -->
        <form action="modifier.php?id=<?= $id ?>" method="POST">

            <div class="form-group">
                <label for="nom">Nom <span class="required">*</span></label>
                <input type="text"
                       id="nom"
                       name="nom"
                       value="<?= htmlspecialchars($nom) ?>"
                       maxlength="100"
                       required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description"
                          name="description"
                          rows="4"><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
                <a href="lister.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>

    <!-- Note pédagogique -->
    <div class="pedagogy-box">
        <h3>💡 Ce qui se passe côté PHP/SQL</h3>
        <pre><code>// Requête UPDATE avec WHERE pour cibler la bonne ligne
$stmt = $conn->prepare(
    "UPDATE categories SET nom = ?, description = ? WHERE id = ?"
);
// "ssi" = string, string, integer
$stmt->bind_param("ssi", $nom, $description, $id);
$stmt->execute();</code></pre>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
