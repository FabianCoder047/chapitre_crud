<?php
require_once '../config/database.php';
require_once '../includes/header.php';

$conn = getConnexion();
?>
<section class="page">
    <div class="page-header">
        <h1>📦 Liste des ventes
        </h1>
        <a href="ajouter.php" class="btn btn-primary">+ Nouvelle vente</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    
</section>
