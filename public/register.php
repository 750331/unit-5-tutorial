<?php
session_start();
require __DIR__ . '/../src/db.php';

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'Please fill in every box.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Your password needs at least 8 characters.';
    }

    if (count($errors) === 0) {
        $db = getDb();
        $stmt = $db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        try {
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: signin.php?registered=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = 'That email is already registered.';
            } else {
                throw $e;
            }
        }
    }
}
?>
<?php include 'partials/header.php'; ?>

<div class="container my-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <h1>Register</h1>
      <?php foreach ($errors as $error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
      <form method="post" action="register.php">
        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" class="form-control" id="name" name="name"
                 value="<?= htmlspecialchars($name) ?>">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email"
                 value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password (at least 8 characters)</label>
          <input type="password" class="form-control" id="password" name="password">
        </div>
        <button type="submit" class="btn btn-primary">Create account</button>
      </form>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>