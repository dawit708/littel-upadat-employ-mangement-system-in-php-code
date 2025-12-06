<?php
session_start();

if(!isset($_SESSION['role']) || !isset($_SESSION['id'])){
    header("Location: ../login.php?error=" . urlencode("Please login first"));
    exit();
}

if($_SESSION['role'] !== 'employee'){
    header("Location: ../tasks.php?error=" . urlencode("Unauthorized access"));
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if(!isset($_POST['status']) || !isset($_POST['id'])){
        header("Location: ../edit-task-employee.php?error=" . urlencode("All fields are required"));
        exit();
    }

    require "../DB_connection.php";
    require "model/Task.php";

    function validate_input($data){
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    $status = validate_input($_POST['status']);
    $id = validate_input($_POST['id']);

    if($status === ""){
        header("Location: ../edit-task-employee.php?id=$id&error=" . urlencode("Status is required"));
        exit();
    }

    $data = [$status, $id];

    if(Update_task_status($conn, $data)){
        header("Location: ../edit-task-employee.php?id=$id&success=" . urlencode("Task updated successfully"));
        exit();
    } else {
        header("Location: ../edit-task-employee.php?id=$id&error=" . urlencode("Database update failed"));
        exit();
    }

} else {
    header("Location: ../tasks.php?error=" . urlencode("Invalid request"));
    exit();
}

?>
