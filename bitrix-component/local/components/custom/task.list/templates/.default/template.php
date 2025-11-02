<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

// Получаем переменные из component.php
$status = $arResult['STATUS'];
$result = $arResult['RESULT'];
$conn = $arResult['CONN'];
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

<!-- фильтр -->
<form method="GET">
    <select name="status" onchange="this.form.submit()">
        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Все</option>
        <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>Новое</option>
        <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>В процессе</option>
        <option value="done" <?= $status === 'done' ? 'selected' : '' ?>>Завершено</option>
    </select>
</form>

<!-- кнопка добавления -->
<button onclick="document.getElementById('form').style.display='block'">Добавить задачу</button>

<!-- форма добавления -->
<div id="form" style="display:none; margin: 20px 0;">
    <form method="POST">
        <input type="text" name="employee" placeholder="Имя сотрудника" required>
        <input type="text" name="task" placeholder="Название задачи" required>
        <button name="add_task">Добавить задачу</button>
    </form>
</div>

<!-- таблица -->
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

<?php
// закрытие соединения
mysqli_close($conn);
?>
</body>
</html>