<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: todoapp/auth/login.php");
    exit;
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="container mt-5">
    <h1 class="text-center">Merhaba, <?php echo $_SESSION['user_name']; ?>!</h1>
    <p class="text-center">To-Do Listene Hoş Geldin.</p>
</div>

<?php require_once __DIR__ . '/todoui.php'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

