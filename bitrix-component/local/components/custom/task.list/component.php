<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

class TaskListComponent extends CBitrixComponent
{
    private function getDBConnection()
    {
        $db_server = "127.0.0.1";
        $db_user = "root";
        $db_password = "";
        $db_name = "task";

        $conn = mysqli_connect($db_server, $db_user, $db_password, $db_name);
        if (!$conn) {
            throw new Exception("Connection failed: " . mysqli_connect_error());
        }
        return $conn;
    }

    public function executeComponent()
    {
        // код обработки добавления задачи
        if (isset($_POST['add_task'])) {
            $conn = $this->getDBConnection();
            $employee = mysqli_real_escape_string($conn, $_POST['employee']);
            $task = mysqli_real_escape_string($conn, $_POST['task']);
            mysqli_query($conn, "INSERT INTO tasks (employee_name, task_name) VALUES ('$employee', '$task')");
            mysqli_close($conn);
        }

        // код фильтрации
        $status = empty($_GET['status']) ? "all" : $_GET['status'];
        $conn = $this->getDBConnection();
        $query = $status === 'all' ? "SELECT * FROM tasks" : "SELECT * FROM tasks WHERE status='$status'";
        $result = mysqli_query($conn, $query);

        // Передаем данные в шаблон
        $this->arResult['STATUS'] = $status;
        $this->arResult['RESULT'] = $result;
        $this->arResult['CONN'] = $conn;

        // Подключаем шаблон
        $this->includeComponentTemplate();
    }
}
?>