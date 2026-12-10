<?php
require __DIR__ . '/../src/db.php';
$db = getDb();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $db->prepare('SELECT * FROM drinks where WHERE id = ?');
$stmt->execute([$id]);
$drink = $stmt->fetch();
?>
<?php include 'partials/header.php'; ?>

<div class="container my-4">
    <?php if ($drink): ?>
    <div class="row">
        <div class="col-md-6">
            <div class="bg-secondary-subtle text-center py-5">Picture goes here</div>
        </div>
        <div class="col-md-6">
            <h1><?= htmlspecialchars($drink['name']) ?></h1>
            <p><?= htmlspecialchars($drink['description']) ?></p>
            <p class="fw-bold">&pound;<?= number_format()
<?php include 'partials/footer.php'; ?>