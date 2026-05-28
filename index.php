<?php
// ============================================================
//  PAGE D'ACCUEIL — Tableau de bord
// ============================================================
require_once 'config/database.php';
require_once 'includes/header.php';

$conn = getConnexion();

// Compter les catégories
$res_cat  = $conn->query("SELECT COUNT(*) AS total FROM categories");
$nb_cat   = $res_cat->fetch_assoc()['total'];

// Compter les produits
$res_prod = $conn->query("SELECT COUNT(*) AS total FROM produits");
$nb_prod  = $res_prod->fetch_assoc()['total'];

// Valeur totale du stock
$res_val  = $conn->query("SELECT SUM(prix * stock) AS valeur FROM produits");
$valeur   = $res_val->fetch_assoc()['valeur'] ?? 0;

$conn->close();
?>

<section class="dashboard">
    <h1>📊 Tableau de bord</h1>
    <p class="subtitle">Bienvenue dans votre application de gestion CRUD.</p>

    <div class="cards">
        <div class="card card-blue">
            <div class="card-icon">📂</div>
            <div class="card-info">
                <span class="card-number"><?= $nb_cat ?></span>
                <span class="card-label">Catégories</span>
            </div>
            <a href="categories/lister.php" class="card-link">Gérer →</a>
        </div>

        <div class="card card-green">
            <div class="card-icon">📦</div>
            <div class="card-info">
                <span class="card-number"><?= $nb_prod ?></span>
                <span class="card-label">Produits</span>
            </div>
            <a href="products/lister.php" class="card-link">Gérer →</a>
        </div>

        <div class="card card-orange">
            <div class="card-icon">💰</div>
            <div class="card-info">
                <span class="card-number"><?= number_format($valeur, 0, ',', ' ') ?> F</span>
                <span class="card-label">Valeur du stock</span>
            </div>
        </div>
    </div>

    <!-- Explication pédagogique -->
    <div class="info-box">
        <h2>🎓 Ce que vous allez apprendre</h2>
        <table class="crud-table">
            <thead>
                <tr>
                    <th>Lettre</th>
                    <th>Opération</th>
                    <th>SQL</th>
                    <th>Fichier PHP</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><strong>C</strong></td><td>Create — Créer</td><td><code>INSERT INTO</code></td><td>ajouter.php</td></tr>
                <tr><td><strong>R</strong></td><td>Read — Lire</td><td><code>SELECT</code></td><td>lister.php</td></tr>
                <tr><td><strong>U</strong></td><td>Update — Modifier</td><td><code>UPDATE</code></td><td>modifier.php</td></tr>
                <tr><td><strong>D</strong></td><td>Delete — Supprimer</td><td><code>DELETE</code></td><td>supprimer.php</td></tr>
            </tbody>
        </table>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
