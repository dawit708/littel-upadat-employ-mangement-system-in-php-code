<?php 
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role']=="employee") { 
     include "DB_connection.php";
     include "app/model/User.php"; 
    $user = get_user_by_id($conn, $_SESSION['id'])
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<input type="checkbox" id="checkbox">
<?php include "inc/header.php" ?>
<div class="body">
<?php include "inc/nav.php" ?>
<section class="section-1">
   <h4 class="title">Edit Profile<a href="profile.php"> profile</a></h4>
   <table class="main-table " style="max-width:300px;">
<form class="form-1" method="POST" action="app/Update-profile.php">
    
   <?php if (isset($_GET['error'])) {?>
<div class="danger" role="alert">
<?php echo stripslashes($_GET['error']);?>
</div>
<?php } ?>

<?php if (isset($_GET['success'])) { ?>
<div class="success" role="alert">
<?php echo stripslashes($_GET['success']);?>
</div>
<?php } ?>
    <div class="input-holder">
        <label >Full Name</label>
        <input type="text" name="full_name" class="input-1" placeholder="Full Name" value="<?= $user['full_name']?>"> <br>
    </div>
    <div class="input-holder">
        <label >old Password </label>
        <input type=" password " name="password" class="input-1" placeholder=" old password " value="******" > <br>
    </div>
    <div class="input-holder">
        <label > New Password </label>
        <input type=" password " name="new_password" class="input-1" placeholder="new_password "> <br>
    </div>
     <div class="input-holder">
        <label >confirm Password </label>
        <input type=" password " name="confirm_password" class="input-1" placeholder=" confirm_password "> <br>
    </div>
    <button class="edit-btn">change</button>
   </form>
</section>
</div>
<script type="text/javascript">
    var active = document.querySelector("#navList li:nth-child(3)");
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