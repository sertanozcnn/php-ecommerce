<?php declare(strict_types=1);
include __DIR__ . '/../layouts/components/top.php';
include __DIR__ . '/../layouts/lang.php';

$error_message = '';
$success_message = '';

// Token kontrolü
$token = trim($_GET['token'] ?? '');

if (!$token) {
    $error_message = $translations['invalid_token'];
} else {
   $stmt = $pdo->prepare("
       SELECT * FROM users 
       WHERE token = :token AND role = :role AND token_expires > NOW() AND reset_attempts < 5
   ");
   $stmt->execute([
       ':token' => $token,
       ':role'  => 'admin'
   ]);

   $user = $stmt->fetch(PDO::FETCH_ASSOC);
   if (!$user) {
       $error_message = $translations['invalid_token'];
   }
}

// CSRF oluştur
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Form gönderimi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    try {
        $csrf = $_POST['csrf_token'] ?? '';
        if (!$csrf || $csrf !== $_SESSION['csrf_token']) throw new Exception($translations['csrf_invalid']);

        $password = $_POST['password'] ?? '';
        $retype   = $_POST['retype_password'] ?? '';

        if (empty($password) || empty($retype)) throw new Exception($translations['passwords_mismatch']);

        if ($password !== $retype) {
            $pdo->prepare("UPDATE users SET reset_attempts = reset_attempts + 1 WHERE id = ?")
                ->execute([$user['id']]);
            throw new Exception($translations['passwords_mismatch']);
        }

        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ?, token = NULL, token_expires = NULL, reset_attempts = 0 WHERE id = ?")
            ->execute([$password_hashed, $user['id']]);

        $_SESSION['success_message'] = $translations['password_reset_success'];
        header("Location: " . ADMIN_URL . "auth/login.php");
        exit;

    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}
?>

<section class="section">
<div class="container container-login">
    <div class="card card-primary border-box">
        <div class="card-header text-center"><h4><?= $translations['reset_password_title'] ?></h4></div>
        <div class="card-body">

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['success_message'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="<?= $translations['new_password'] ?>" autofocus>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="retype_password" placeholder="<?= $translations['retype_password'] ?>">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary w-100"><?= $translations['submit'] ?></button>
                </div>
                <div class="form-group text-center">
                    <a href="<?= ADMIN_URL ?>auth/login.php"><?= $translations['back_to_login'] ?></a>
                </div>
            </form>

        </div>
    </div>
</div>
</section>

<?php include __DIR__ . '/../layouts/components/footer.php'; ?>
