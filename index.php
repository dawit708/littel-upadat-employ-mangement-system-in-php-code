<?php 
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])) { 
    include "DB_connection.php";
    include "app/model/Task.php";
    include "app/model/User.php";

if ($_SESSION['role'] == "admin") {

       $due_today_task = count_tasks_due_today($conn);
       $overdue_task = count_tasks_overdue($conn);
       $NoDeadline_task = count_tasks_NoDeadline($conn);
       $num_task = count_tasks($conn);
       $num_users = count_employers($conn);
       $pending = count_pending_tasks($conn);
       $in_progress = count_in_progress_tasks($conn);
       $completed = count_completed_tasks($conn);

} else {

    $num_my_task = count_my_tasks($conn,$_SESSION['id']);
    $overdue_task = count_my_tasks_overdue($conn,$_SESSION['id']);
    $NoDeadline_task = count_my_tasks_NoDeadline($conn,$_SESSION['id']);
     $pending = count_my_pending_tasks($conn,$_SESSION['id']);
    $in_progress = count_my_in_progress_tasks($conn,$_SESSION['id']);
    $completed = count_my_completed_tasks($conn,$_SESSION['id']);
   

}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="css/style.css">

<style>
body { background: chartreuse; }
.dashboard{
    display: flex;
    flex-wrap: wrap;
    max-width: 650px;
    width: 95%;
    gap: 10px; 
}
.dashboard-item {
    width: 150px;
    height: 100px;
    background: #262931;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color:white;
}
.dashboard-item i {
    font-size: 30px;
    margin-bottom: 5px;
    color:white;
}
</style>

</head>
<body>

<input type="checkbox" id="checkbox">
<?php include "inc/header.php" ?>

<div class="body">
<?php include "inc/nav.php" ?>

<section class="section-1">

<?php if ($_SESSION['role']=="admin") { ?>

    <div class="dashboard">

        <div class="dashboard-item">
            <i class="fa fa-users"></i>
            <span><?=$num_users?> Employee(s)</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-tasks"></i>
            <span><?=$num_task?> All Tasks</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-window-close"></i>
            <span><?=$overdue_task?> Overdue</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-calendar-o"></i>
            <span><?=$NoDeadline_task?> No Deadline</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-clock-o"></i>
            <span><?=$due_today_task?> Due Today</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-bell"></i>
            <span><?=$overdue_task?> Notifications</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-square-o"></i>
            <span><?=$pending?> Pending</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-spinner"></i>
            <span><?=$in_progress?> In Progress</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-check-square-o"></i>
            <span><?=$completed?> Completed</span>
        </div>

    </div>

<?php } else { ?>

    <div class="dashboard">

        <div class="dashboard-item">
            <i class="fa fa-tasks"></i>
            <span><?=$num_my_task?> My Tasks</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-window-close"></i>
            <span><?=$overdue_task?> Overdue</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-calendar-o"></i>
           <span><?= count($NoDeadline_task) ?> No Deadline</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-square-o"></i>
            <span><?=$pending?> Pending</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-spinner"></i>
            <span><?=$in_progress?> In Progress</span>
        </div>

        <div class="dashboard-item">
            <i class="fa fa-check-square-o"></i>
            <span><?=$completed?> Completed</span>
        </div>

    </div>

<?php } ?>

</section>
</div>

<script>
    var active = document.querySelector("#navList li:nth-child(1)");
    active.classList.add("active");
</script>

</body>
</html>

<?php 
} else { 
    $em = "First login"; 
    header("location: login.php?error=$em"); 
    exit(); 
} 
?>
