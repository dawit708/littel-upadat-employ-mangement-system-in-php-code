<?php 
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])&& $_SESSION['role']=="admin") { 
    include "DB_connection.php";
    include "app/model/Task.php";
     include "app/model/User.php";
    $tasks = get_all_tasker($conn); 
    $users = get_all_users($conn);
?>
<!DOCTYPE html>
<html>
<head>
<title>All tasks</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<input type="checkbox" id="checkbox">
<?php include "inc/header.php" ?>
<div class="body">
<?php include "inc/nav.php" ?>
<section class="section-1">
<h4 class="title">All tasks (3)<a href="create_task.php">create_task</a></h4>

    <?php if (isset($_GET['success'])) { ?>
<div class="success" role="alert">
<?php 
    echo htmlspecialchars(stripslashes($_GET['success']));
?>
</div>
<?php } ?> 
    <?php if (is_array($tasks) && count($tasks) > 0) { ?>
<table class="main-table ">
<tr>
 <th>#</th>
  <th>Title</th>
<th>description</th>
<th>assigned_to</th>
<th>Due Date</th>
<th>Status</th>
<th>Action</th>
 </tr>
<?php $i = 0; foreach ( $tasks as $task) { ?>
<tr>
 <td><?= ++$i ?></td>
 <td><?= htmlspecialchars($task['title']) ?></td>
 <td><?= htmlspecialchars($task['description']) ?></td>
 <td>
    <?php 
    foreach($users as $user){
    if($user['id']==htmlspecialchars($task['assigned_to'])){
        echo $user['full_name'];
    }}?>
</td>
 <td><?= htmlspecialchars($task['due_date']) ?></td>
 <td><?= htmlspecialchars($task['status']) ?></td>
 <td>
 <a href="edit-task.php?id=<?= $task['id'] ?>" class="edit-btn">Edit</a>
 <a href="delete-task.php?id=<?= $task['id'] ?>" class="delete-btn">Delete</a>
 </td>
 </tr> 
  <?php } ?>
 </table>
 <?php } else { ?>
 <h3>No tasks found.</h3>
 <?php } ?>
</section>
</div>
<script type="text/javascript">
 var active = document.querySelector("#navList li:nth-child(4)");
 active.classList.add("active"); 
</script>
</body>
</html>
<?php 
} else { 
 $em = "First login"; 
 header("location: login.php?error=" . urlencode($em)); 
 exit(); 
} 

?>
