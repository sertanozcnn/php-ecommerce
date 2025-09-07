<?php declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

 ?>
<?php include __DIR__ . '/../layouts/components/top.php'; ?>
<?php include __DIR__ . '/../layouts/lang.php'; ?>

<?php
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        if (!$email) throw new Exception($translations['email_invalid']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
        $stmt->execute([$email, 'admin']);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) throw new Exception($translations['email_not_found']);

        $token = bin2hex(random_bytes(32));
        $pdo->prepare("
            UPDATE users 
            SET token = ?, token_expires = (NOW() + INTERVAL 1 HOUR), reset_attempts = 0 
            WHERE id = ?
        ")->execute([$token, $user['id']]);

        $reset_link = ADMIN_URL . "auth/reset-password.php?token=" . $token;

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;
        $mail->setFrom(SMTP_FROM, "Admin Panel");
        $mail->addAddress($email, $user['full_name']);
        $mail->isHTML(true);
        $mail->Subject = "Password Reset Request";
        $mail->Body = "Hello {$user['full_name']},<br>Click the link to reset your password: <a href='{$reset_link}' target='_blank'>{$translations['forget_password']}</a>";
        $mail->send();

        $_SESSION['success_message'] = $translations['reset_link_sent'];
        header("Location: " . $_SERVER['PHP_SELF']);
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
                    <h4 class="text-center"><?= $translations['forget_password_title'] ?></h4>
                </div>
                <div class="card-body card-body-auth">

                

                    <form method="POST" action="">
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="<?= $translations['email_address'] ?>" autofocus>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-lg w_100_p" id="submitBtn">
                                <span id="btnText"><?= $translations['submit'] ?></span>
                                <span id="btnLoader" style="display:none;"><i class="fas fa-spinner fa-spin"></i></span>
                            </button>
                        </div>
                        <div class="form-group">
                            <div>
                                <a href="<?php echo ADMIN_URL; ?>auth/login.php"><?= $translations['back_to_login'] ?></a>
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
