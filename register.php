
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration and login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="./registerCSS/style.css">
</head>
<body>
<div class="continer" id="signUp" style="display:none">
<h1 class="Form-title">Register</h1>
<form method="post" action="singup.php" >
<div class="input-group">
<i class="fas fa-user"></i>
<input type="text" name="FName" placeholder="first name" id="first name" required>
<label for="fname">First name</label>
</div>
<div class="input-group">
 <i class="fas fa-user"></i>
 <input type="text" name="LName" placeholder="Last name" id="last name" required>
<label for="Lname">Last name</label>   
</div>
<div class="input-group">
 <i class="fas fa-envelope"></i>
 <input type="email" name="Email" placeholder="Email" id="Email" required>
<label for="email">Email</label>   
</div>
<div class="input-group">
 <i class="fas fa-lock"></i>
 <input type="password" name="password" placeholder="password" id="password" required>
<label for="password">Password</label>  <br>
<input type="submit" class="btn" value="sign Up" name="signup"> 
</div>
</form>
<p class="or">
........or........
</p>
<div class="icons">
  <a href="google-login.php"><i class="fab fa-google"></i></a>                                                  
 
      <i class="fab fa-facebook"></i> 
</div>
<div class="links">
    <p>Already Have Account?</p>
    <button id="signInButton">Sign In</button>
</div>
  </div> 
  
  <div class="continer" id="signIn">
<h1 class="Form-title">Sign In</h1>
<form method="post" action="singup.php" >

<div class="input-group">
 <i class="fas fa-envelope"></i>
 <input type="email" name="Email" placeholder="Email" id="Email" required>
<label for="email">Email</label>   
</div>
<div class="input-group">
 <i class="fas fa-lock"></i>
 <input type="password" name="password" placeholder="password" id="password" required>
<label for="password">Password</label>  <br>
</div>
<p class="recover">
<a href="#">Recover password</a>

</p>
<input type="submit" class="btn" value="sign In" name="signIn"> 

</form>
<p class="or">
........or........
</p>
<div class="icons">
    <i class="fab fa-google"></i> 
     <i class="fab fa-facebook"></i> 
</div>
<div class="links">
    <p>Don't have an Account yet?</p>
    <button id="signUpButton">Sign Up</button>
</div>
  </div>
  <script src="./js/script.js"></script>
</body>
</html>
