<?php
session_start();

if(!isset($_SESSION['role']) || !isset($_SESSION['id'])) {
    header("Location: ../login.php?error=" . urlencode("Please login first"));
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../create_task.php?error=" . urlencode("Only admin can create tasks"));
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(!isset($_POST['title'], $_POST['description'], $_POST['assigned_to'], $_POST['due_date'])) {
    header("Location: ../create_task.php?error=" . urlencode("All fields are required"));
    exit();
}

    require "../DB_connection.php";
    require "model/Task.php";

    function validate_input($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    $title = validate_input($_POST['title']);
    $description = validate_input($_POST['description']);
    $assigned_to = validate_input($_POST['assigned_to']);
    $due_date = validate_input($_POST['due_date']);

    if($title === "") {
        header("Location: ../create_task.php?error=" . urlencode("Title is required"));
        exit();
    }

    if($description === "") {
        header("Location: ../create_task.php?error=" . urlencode("Description is required"));
        exit();
    }

    if($assigned_to === "") {
        header("Location: ../create_task.php?error=" . urlencode("Select is required"));
        exit();
    }

    $data = [$title, $description, $assigned_to,$due_date];

    if(insert_tasker($conn, $data)) {
        header("Location: ../create_task.php?success=" . urlencode("Task added successfully"));
        exit();
    } else {
        header("Location: ../create_task.php?error=" . urlencode("Database insert failed"));
        exit();
    }
} else {
    header("Location: ../create_task.php?error=" . urlencode("Invalid request"));
    exit();
}
?>
