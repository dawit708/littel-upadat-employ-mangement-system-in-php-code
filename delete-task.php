<?php 
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])&& $_SESSION['role']=="admin") { 

    include "DB_connection.php";
    include "app/model/Task.php";

    
    if(!isset($_GET['id'])){
        header("location: tasks.php"); 
        exit(); 
    }
    
    $id = $_GET['id'];
    $task = get_task_by_id($conn, $id);

    if($task == 0){
 
        $em = "User not found or ID is invalid";
        header("location: tasks.php?error=" . urlencode($em)); 
        exit(); 
    }
    
    $data = array($id); 
    
    delete_task($conn, $data);
    
    $sm = "User deleted successfully"; 
    header("location: tasks.php?success=" . urlencode($sm)); 
    exit();
    
} else { 
    $em = "First login"; 
    header("location: login.php?error=" . urlencode($em)); 
    exit(); 
} 
?>