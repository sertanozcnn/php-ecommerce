<?php declare(strict_types=1);
include 'layouts/components/top.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ' . ADMIN_URL . 'auth/login.php');
    exit;
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $new_password = $_POST['new_password'] ?? '';
        $retype_password = $_POST['retype_password'] ?? '';

        if (!$full_name) throw new Exception($translations['full_name_empty']);
        if (!$email) throw new Exception($translations['email_empty']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception($translations['email_invalid']);
        if ($new_password && $new_password !== $retype_password) throw new Exception($translations['password_mismatch']);

        // Mevcut admin verisini al
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id=? AND role='admin'");
        $stmt->execute([$_SESSION['admin']['id']]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$admin) throw new Exception($translations['email_not_found']);

        // Fotoğraf yükleme
        $photo_path = $admin['photo'];
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['photo']['tmp_name'];
            $file_name = time() . '_' . basename($_FILES['photo']['name']);
            $upload_dir = __DIR__ . '/../dist-admin/images/';

            // MIME tipi kontrolü
            $allowed_types = ['image/jpeg','image/png','image/gif'];
            if(!in_array(mime_content_type($file_tmp), $allowed_types)){
                throw new Exception($translations['invalid_file_type']);
            }

            // Dosya boyutu limiti (2MB)
            if($_FILES['photo']['size'] > 2*1024*1024){
                throw new Exception($translations['file_size_error']);
            }

            if (!move_uploaded_file($file_tmp, $upload_dir . $file_name)) {
                throw new Exception($translations['photo_upload_error']);
            } else {
                $photo_path = $file_name;
            }
        }

        // Şifre hashle
          $password_to_save = $admin['password'];
        if ($new_password) {
            $password_to_save = password_hash($new_password, PASSWORD_DEFAULT);
        }

        // Güncelleme
        $update = $pdo->prepare("UPDATE users SET full_name=?, email=?, password=?, photo=? WHERE id=?");
        $update->execute([$full_name, $email, $password_to_save, $photo_path, $admin['id']]);

        // Session güncelle
        $_SESSION['admin'] = [
            'id' => $admin['id'],
            'full_name' => $full_name,
            'email' => $email,
            'photo' => $photo_path,
            'role' => 'admin'
        ];


        $_SESSION['success_message'] = $translations['profile_update_success'];
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;

    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1><?= $translations['edit_profile_title'] ?></h1>
        </div>
        <div class="section-body">
           
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <!-- Sol taraf: Profil fotoğrafı ve dosya seçme -->
                                    <div class="col-md-3 text-center">
                                        <?php 
                                        $photo = $_SESSION['admin']['photo'] ?? '';
                                        $photo_path = $photo !== '' ? $photo : 'default.png';
                                        ?>
                                        <img src="<?= BASE_URL ?>dist-admin/images/<?= $photo_path ?>" 
                                            alt="Profile Photo" 
                                            class="profile-photo w_100_p mb-2" 
                                            id="profilePreview">

                                        <input type="file" class="d-none" id="photoInput" name="photo" accept="image/*">

                                        <label for="photoInput" class="btn btn-outline-primary btn-block">
                                            <?= $translations['choose_file'] ?? 'Choose File' ?>
                                        </label>

                                        <p id="fileName" class="mt-2 text-truncate">No file chosen</p>
                                    </div>

                                    <!-- Sağ taraf: Form alanları -->
                                    <div class="col-md-9">
                                        <div class="mb-4">
                                            <label class="form-label"><?= $translations['full_name'] ?></label>
                                            <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($_SESSION['admin']['full_name']) ?>">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label"><?= $translations['email'] ?> *</label>
                                            <input type="text" class="form-control" name="email" value="<?= htmlspecialchars($_SESSION['admin']['email']) ?>">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label"><?= $translations['password_optional'] ?></label>
                                            <input type="password" class="form-control" name="new_password">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label"><?= $translations['retype_password'] ?></label>
                                            <input type="password" class="form-control" name="retype_password">
                                        </div>
                                        <div class="mb-4">
                                            <button type="submit" class="btn btn-primary"><?= $translations['update'] ?></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'layouts/components/footer.php'; ?>

