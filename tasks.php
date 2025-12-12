<?php 
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])&& $_SESSION['role']=="admin") { 
    include "DB_connection.php";
    include "app/model/Task.php";
     include "app/model/User.php";
     $text="All Task";
     if (isset($_GET['due_date']) && $_GET['due_date'] =="Due Today") {
        $text="Due Today";
        $tasks = get_all_tasker_due_today($conn); 
         $num_task =count_tasks_due_today($conn);
     }else if (isset($_GET['due_date']) && $_GET['due_date'] =="Overdue") {
        $text="Overdue";
        $tasks = get_all_tasker_overdue($conn); 
        $num_task =count_tasks_overdue($conn);
     }else if (isset($_GET['due_date']) && $_GET['due_date'] =="No Deadline") {
        $text="No Deadline";
        $tasks = get_all_tasker_NoDeadline($conn); 
         $num_task =count_tasks_NoDeadline($conn);
     } else{
    $tasks = get_all_tasker($conn); 
    $num_task =count_tasks($conn);

     }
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
<h4 class="title-2">
<a href="create_task.php" class="edit-btn" >create_task</a>
<a href="tasks.php?due_date=Due Today">Due Today</a>
<!-- <a href="tasks.php?due_date=Due This week">Due This week</a> -->
<a href="tasks.php?due_date=Overdue">Overdue</a>
<a href="tasks.php?due_date=No Deadline">No Deadline</a>
<a href="tasks.php">All Tasks</a>
</h4>
<h4 class="title-2"><?=$text?> (<?= $num_task?>)</h4>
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
<td>
<?php 
    if (empty($task['due_date']) || $task['due_date'] == "0000-00-00") {
        echo "No Deadline";
    } else {
        echo htmlspecialchars($task['due_date']);
    }
?>
</td>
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
