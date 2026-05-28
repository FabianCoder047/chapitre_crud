<?php
// ============================================================
//  CATÉGORIES — CREATE (Créer / Ajouter)
//  Opération CRUD : C
// ============================================================
require_once '../config/database.php';

$erreurs = [];
$nom = $description = '';

// ── Traitement du formulaire (méthode POST) ──────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupération et nettoyage des données
    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // 2. Validation
    if (empty($nom)) {
        $erreurs[] = "Le nom de la catégorie est obligatoire.";
    } elseif (strlen($nom) > 100) {
        $erreurs[] = "Le nom ne doit pas dépasser 100 caractères.";
    }

    // 3. Si pas d'erreurs → INSERT en base
    if (empty($erreurs)) {
        $conn = getConnexion();

        // Requête préparée (protection contre l'injection SQL)
        $stmt = $conn->prepare(
            "INSERT INTO categories (nom, description) VALUES (?, ?)"
        );
        // "ss" = deux paramètres de type string
        $stmt->bind_param("ss", $nom, $description);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            // Redirection après succès (pattern PRG : Post-Redirect-Get)
            header("Location: lister.php?msg=Catégorie ajoutée avec succès");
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
?>

<section class="page">
    <div class="page-header">
        <h1>➕ Ajouter une Catégorie</h1>
        <a href="lister.php" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($erreurs as $e): ?>
                    <li>❌ <?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form action="ajouter.php" method="POST">

            <div class="form-group">
                <label for="nom">Nom de la catégorie <span class="required">*</span></label>
                <input type="text"
                       id="nom"
                       name="nom"
                       value="<?= htmlspecialchars($nom) ?>"
                       placeholder="Ex: Électronique"
                       maxlength="100"
                       required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Décrivez cette catégorie..."><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="lister.php" class="btn btn-secondary">Annuler</a>
            </div>

        </form>
    </div>

    <!-- Note pédagogique -->
    <div class="pedagogy-box">
        <h3>💡 Ce qui se passe côté PHP/SQL</h3>
        <pre><code>// 1. Préparer la requête (sécurisé)
$stmt = $conn->prepare(
    "INSERT INTO categories (nom, description) VALUES (?, ?)"
);

// 2. Lier les paramètres ("ss" = string, string)
$stmt->bind_param("ss", $nom, $description);

// 3. Exécuter
$stmt->execute();</code></pre>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
