<?php
session_start();
require_once __DIR__ . '/../models/userfunctions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Lütfen tüm alanları doldurun.';
    } else {
        if (registerUser($name, $email, $password)) {
            header("Location: login.php");
            exit;
        } else {
            $error = 'Kayıt başarısız. Lütfen tekrar deneyin.';
        }
    }


    if (registerUser($name, $email, $password)) {
        header("Location: login.php");
        exit;
    } else {
        $error = 'Kayıt başarısız. Email zaten kullanılıyor veya bir hata oluştu.';
    }

}
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="text-center">Kayıt Ol</h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">İsim</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Şifre</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Kayıt Ol</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <p>Zaten bir hesabınız var mı? <a href="login.php">Giriş Yap</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
