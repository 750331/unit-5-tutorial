<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit;
}

$isAdmin = ($_SESSION['role'] === 'admin');
if (!$isAdmin) {
    http_response_code(403);
} else {
    require __DIR__ . '/../src/db.php';
    $db = getDb();
    $drinks = $db->query('SELECT * FROM drinks ORDER BY stock, name')->fetchAll();
}
?>
<?php include 'partials/header.php'; ?>

<div class="container my-4">
    <?php if (!$isAdmin): ?>
    <div class="alert alert-danger">Sorry, this page is for admins only.</div>
    <a href="menu.php" class="btn btn-secondary">Back to menu</a>
    <?php else: ?>
    <h1>Stock check</h1>
    <table class="table table-striped">
        <tr><th>Drink</th><th>Stock</th></tr>
        <?php foreach ($drinks as $drink): ?>
        <tr>
            <td><?= htmlspecialchars($drink['name']) ?></td>
            <td><?= (int) $drink['stock'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>