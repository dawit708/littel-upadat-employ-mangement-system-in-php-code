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

    if(!isset($_POST['title'],$_POST['id'], $_POST['due_date'], $_POST['description'], $_POST['assigned_to'])) {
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
      $id = validate_input($_POST['id']);
     $due_date = validate_input($_POST['due_date']);

    if($title === "") {
        header("Location: ../edit-task.php?error=" . urlencode("Title is required $em&id=$id"));
        exit();
    }

    if($description === "") {
        header("Location: ../edit-task.php?error=" . urlencode("Description is required $em&id=$id"));
        exit();
    }

    if($assigned_to === "") {
        header("Location: ../edit-task.php?error=" . urlencode("Select user $em&id=$id"));
        exit();
    }

    $data = [$title, $description, $assigned_to,$id,$due_date];

    if(Update_task($conn, $data)) {
        header("Location: ../edit-task.php?success=" . urlencode("Task Update successfully $em&id=$id"));
        exit();
    } else {
        header("Location: ../edit-task.php?error=" . urlencode("Database insert failed"));
        exit();
    }
} else {
    header("Location: ../login.php?error=" . urlencode("Invalid request"));
    exit();
}
?>
