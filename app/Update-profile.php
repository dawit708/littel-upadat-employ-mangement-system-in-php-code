<?php
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])) {  
    if (isset($_POST['new_password']) && isset($_POST['confirm_password']) && isset($_POST['password']) && isset($_POST['full_name']) && $_SESSION['role'] == 'employee') { 
        include "../DB_connection.php";   
        
        function validate_input($data) {         
            $data = trim($data);         
            $data = stripslashes($data);         
            $data = htmlspecialchars($data);         
            return $data;     
        }      
        
        $full_name = validate_input($_POST['full_name']); 
        $password = validate_input($_POST['password']);
        $new_password = validate_input($_POST['new_password']); 
        $confirm_password = validate_input($_POST['confirm_password']); 
        $id = $_SESSION['id'];
        
        if (empty($full_name)) {   
            $em = "Full name is required";   
            header("location: ../edit_profile.php?error=$em&id=$id");   
            exit();  
        } else if (empty($password) || empty($new_password) || empty($confirm_password)) {   
            $em = "Password is required";   
            header("location: ../edit_profile.php?error=$em&id=$id");   
            exit();  
        } else if ($confirm_password != $new_password) {   
            $em = "New password and confirm password do not match!";   
            header("location: ../edit_profile.php?error=$em&id=$id");   
            exit();            
        } else if (strlen($new_password) < 6) { // Added password strength check
            $em = "Password must be at least 6 characters long";
            header("location: ../edit_profile.php?error=$em&id=$id");
            exit();
        } else {
            include "model/User.php";
            $user = get_user_by_id($conn, $id);
            
            if($user) {
                if(password_verify($password, $user['password'])) { 
                    // Check if new password is different from old password
                    if(password_verify($new_password, $user['password'])) {
                        $em = "New password cannot be the same as old password";
                        header("location: ../edit_profile.php?error=$em&id=$id");
                        exit();
                    }
                    
                    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $data = array($full_name, $new_password_hash, $id);
                    
                    if (Update_profile($conn, $data)) {
                        $sm = "Profile updated successfully";
                        header("location: ../edit_profile.php?success=$sm&id=$id");
                        exit();
                    } else {
                        $em = "Failed to update profile";
                        header("location: ../edit_profile.php?error=$em&id=$id");
                        exit();
                    }
                } else {
                    $em = "Incorrect current password";
                    header("location: ../edit_profile.php?error=$em&id=$id");
                    exit();
                } 
            } else {
                $em = "User not found";
                header("location: ../edit_profile.php?error=$em&id=$id");
                exit();
            }    
        }
    } else {
        $em = "Invalid request";
        header("location: ../edit_profile.php?error=$em");
        exit();
    }
} else {
    header("location: ../login.php");
    exit();
}
?>