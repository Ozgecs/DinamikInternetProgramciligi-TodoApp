<?php
require_once __DIR__ . '/../config/db.php';

function addTask($user_id, $title, $description = '') {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, status) VALUES (?, ?, ?, 'pending')");
    $stmt->bind_param("iss", $user_id, $title, $description);
    return $stmt->execute();
}

function getTasks($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tasks = [];
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
    return $tasks;
}

function deleteTask($task_id, $user_id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $task_id, $user_id);
    return $stmt->execute();
}

function toggleTask($task_id, $user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $task_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) return false;

    $task = $result->fetch_assoc();
    $new_status = ($task['status'] === 'completed') ? 'pending' : 'completed';

    $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $new_status, $task_id, $user_id);
    return $stmt->execute();
}
?>
