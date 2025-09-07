<?php declare(strict_types=1); ?>
<?php include __DIR__ . '/../layouts/components/top.php'; ?>
<?php include __DIR__ . '/../layouts/lang.php'; ?>

<?php 
if(isset($_SESSION['admin'])){  
    header('Location: '.ADMIN_URL.'dashboard.php');
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['email'])) throw new Exception($translations['email_empty']);
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) throw new Exception($translations['email_invalid']);
        if (empty($_POST['password'])) throw new Exception($translations['password_empty']);

        $q = $pdo->prepare("SELECT * FROM users WHERE email=? AND role=?");
        $q->execute([$_POST['email'], 'admin']);
        $total = $q->rowCount();

        if (!$total) throw new Exception($translations['email_not_found']);

        $result = $q->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            if (!password_verify($_POST['password'], $row['password'])) {
                throw new Exception($translations['password_mismatch']);
            }
        }

        $_SESSION['admin'] = $row;
        header('Location: ' . ADMIN_URL . 'dashboard.php');
        exit;

    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}
?>

<section class="section">
<div class="container container-login">
    <div class="row">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
            <div class="card card-primary border-box">
                <div class="card-header card-header-auth">
                    <h4 class="text-center"><?= $translations['admin_login_title'] ?></h4>
                </div>
                <div class="card-body card-body-auth">

                    <form method="POST" action="">
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="<?= $translations['email_address'] ?>" value="" autofocus>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="password" placeholder="<?= $translations['password'] ?>">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-lg w_100_p">
                                <?= $translations['login'] ?>
                            </button>
                        </div>
                        <div class="form-group">
                            <div>
                                <a href="<?php echo ADMIN_URL; ?>auth/forget-password.php">
                                    <?= $translations['forget_password'] ?>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<?php include __DIR__ . '/../layouts/components/footer.php'; ?>
