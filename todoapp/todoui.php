<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/models/todofunctions.php';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

if (!$user_id) {
    echo "Lütfen giriş yapın!";
    exit;
}

if (isset($_POST['title'])) {
    $title = trim($_POST['title']);
    $description = trim(isset($_POST['description']) ? $_POST['description'] : '');
    if ($title !== '') {
        addTask($user_id, $title, $description);
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['delete'])) {
    $task_id = (int)$_GET['delete'];
    deleteTask($task_id, $user_id);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['toggle'])) {
    $task_id = (int)$_GET['toggle'];
    toggleTask($task_id, $user_id);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

$tasks = getTasks($user_id);
?>

<div class="container mt-4">
    <h2>To-Do Listen</h2>
    <form method="post" class="mb-3">
        <input type="text" name="title" class="form-control mb-2" placeholder="Görev başlığı" required>
        <textarea name="description" class="form-control mb-2" placeholder="Açıklama (opsiyonel)"></textarea>
        <button class="btn btn-success" type="submit">Ekle</button>
    </form>

    <ul class="list-group">
        <?php foreach ($tasks as $task): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span style="text-decoration: <?= $task['status'] === 'completed' ? 'line-through' : 'none' ?>; cursor:pointer;"
                      onclick="window.location='?toggle=<?= $task['id'] ?>'">
                    <strong><?= htmlspecialchars($task['title']) ?></strong>
                    <?php if ($task['description']): ?>
                        - <?= htmlspecialchars($task['description']) ?>
                    <?php endif; ?>
                </span>
                <a href="?delete=<?= $task['id'] ?>" class="btn btn-danger btn-sm">Sil</a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
