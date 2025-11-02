<?php
include "database.php";

// Добавление задачи
if (isset($_POST['add_task'])) {
    $conn = getDBConnection();
    $employee = mysqli_real_escape_string($conn, $_POST['employee']);
    $task = mysqli_real_escape_string($conn, $_POST['task']);
    mysqli_query($conn, "INSERT INTO tasks (employee_name, task_name) VALUES ('$employee', '$task')");
    mysqli_close($conn);
}
// Фильтрация
$status = empty($_GET['status']) ? "all" : $_GET['status'];
$conn = getDBConnection();
$query = $status === 'all' ? "SELECT * FROM tasks" : "SELECT * FROM tasks WHERE status='$status'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tasks</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<h1>Tasks</h1>

<!-- Фильтр -->
<form method="GET">
    <select name="status" onchange="this.form.submit()">
        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Все</option>
        <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>Новое</option>
        <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>В процессе</option>
        <option value="done" <?= $status === 'done' ? 'selected' : '' ?>>Завершено</option>
    </select>
</form>

<!-- Кнопка добавления -->
<button onclick="document.getElementById('form').style.display='block'">Добавить задачу</button>

<!-- Форма добавления -->
<div id="form" style="display:none; margin: 20px 0;">
    <form method="POST">
        <input type="text" name="employee" placeholder="Имя сотрудника" required>
        <input type="text" name="task" placeholder="Название задачи" required>
        <button name="add_task">Добавить задачу</button>
    </form>
</div>

<!-- Таблица -->
<table>
    <tr>
        <th>ID</th>
        <th>Работник</th>
        <th>Задача</th>
        <th>Статус</th>
        <th>Создано</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['employee_name'] ?></td>
            <td><?= $row['task_name'] ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $row['created_at'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php mysqli_close($conn); ?>
</body>
</html>