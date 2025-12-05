
<?php
// home.php — Professional Employee Management System Homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EMS — Employee Management System</title>

<link rel="stylesheet" href="assets/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<!-- Hero Section -->
<div class="hero" id="home">
  <nav class="navbar">
    <div class="logo">
      <h3>Admas Union</h3>
    </div>
    <ul class="nav-links">
      <li><a href="#home" class="active">Home</a></li>
      <li><a href="#about">About Us</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a class="login-btn" href="login.php">Login</a></li>
    </ul>
  </nav>

  <div class="hero-content">
    <h1 id="hello">ADMAS UNION ORGANIZATION </h1>
   <marquee behavior="scroll" direction="left" scrollamount="15">
    WELCOME TO EMPLOY MANAGEMENT SYSTEM IN ADAMS ORGANIZATION
</marquee>
    <p>Manage, Track & Organize Employees Professionally</p>
    <a href="login.php" class="btn btn-primary">Get Started</a>
  </div>
</div>

     
<section class="about" id="about">
  <h2 class="section-title" id="hello">About Us</h2>
  <div class="about-card">
    <p>
      Our Employee Management System provides secure management of employees,
      attendance, tasks, payroll and communication using a modern platform.
    </p>
  </div>
</section>

<!-- Services -->
<section class="services" id="services">
  <h2 class="section-title light" id="hello">Services</h2>
  <div class="services-grid">

    <div class="service-card">
      <i class="fa-solid fa-users icon"></i>
      <h3>Manage Employees</h3>
      <p>Securely store complete employee details with access control.</p>
    </div>

    <div class="service-card">
      <i class="fa-solid fa-calendar-check icon"></i>
      <h3>Create Tasks</h3>
      <p>Assign tasks and track completion with reporting system.</p>
    </div>

    <div class="service-card">
      <i class="fa-solid fa-bell icon"></i>
      <h3>Notification</h3>
      <p>Instant task notifications and updates.</p>
    </div>

    <div class="service-card">
      <i class="fa-solid fa-shield-halved icon"></i>
      <h3>Secure Login</h3>
      <p>Two roles: Admin & Employee — full session security.</p>
    </div>

    <div class="service-card">
      <i class="fa-solid fa-list-check icon"></i>
      <h3>All Tasks Recorded</h3>
      <p>Every task submission stored and visible.</p>
    </div>

   <div class="service-card">
      <i class="fa-solid fa-user-gear icon"></i>
      <h3>Employer Control</h3>
      <p>Full management dashboard control.</p>
    </div>
  </div>
</section>


<!-- Contact -->
<section class="contact" id="contact">
  <h2 class="section-title light" id="hello">Contact Us</h2>

  <div class="contact-container">
    
    <div class="contact-info-box">

      <div class="info-item">
        <i class="fas fa-map-marker-alt"></i>
        <div>
          <h3>Address</h3>
          <p>Admas Union, Addis Ababa Ethiopia</p>
        </div>
      </div>

      <div class="info-item">
        <i class="fas fa-phone"></i>
        <div>
          <h3>Phone</h3>
          <p>+251 900 000 000</p>
        </div>
      </div>

      <div class="info-item">
        <i class="fas fa-envelope"></i>
        <div>
          <h3>Email</h3>
          <p>info@ems.com</p>
        </div>
      </div>

      <div class="info-item">
        <i class="fas fa-clock"></i>
        <div>
          <h3>Working Hours</h3>
          <p>Mon - Fri: 8AM – 6PM</p>
        </div>
      </div>

    </div>

    <div class="contact-form">
      <form action="send_message.php" method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="subject" placeholder="Subject">
        <textarea name="message" rows="6" placeholder="Your Message"></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>

  </div>

  <div class="social-icons" style="text-align:center; display:flex; justify-content:center; gap:35px;">
    <a href="https://facebook.com" target="_blank" style="color:#1877f2;">
      <i class="fab fa-facebook"></i>
    </a>
    <a href="https://t.me" target="_blank" style="color:#0088cc;">
      <i class="fab fa-telegram"></i>
    </a>
    <a href="https://linkedin.com" target="_blank" style="color:#0a66c2;">
      <i class="fab fa-linkedin"></i>
    </a>
    <a href="https://tiktok.com" target="_blank" style="color:red;">
      <i class="fab fa-tiktok"></i>
    </a>
  </div>
</section>

<footer class="footer">
  <div class="footer-container">

    <!-- Logo + About EMS -->
    <div class="footer-section">
      <img src="assets/images/logo.png" class="footer-logo" alt="EMS Logo">
      <h2>EMS</h2>
      <p>
        Advanced Employee Management System for better organizational workflow and productivity.
      </p>
    </div>

    <!-- Quick Links -->
    <div class="footer-section">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>

    <!-- Services -->
    <div class="footer-section">
      <h3>Services</h3>
      <ul>
        <li>Task Assignment</li>
        <li>Attendance Records</li>
        <li>Salary Management</li>
        <li>Reports</li>
      </ul>
    </div>

         
   
   <div class="footer-section">
    <h3>Follow us</h3>
    <ul>
      <li>
    <div class="social-icons" style="text-align:center; display:flex; justify-content:center; gap:35px;">
<a href="https://facebook.com" target="_blank" style="color:#1877f2;">
      <i class="fab fa-facebook"></i>
    </a>
    <a href="https://t.me" target="_blank" style="color:#0088cc;">
      <i class="fab fa-telegram"></i>
    </a>
    <a href="https://linkedin.com" target="_blank" style="color:#0a66c2;">
      <i class="fab fa-linkedin"></i>
    </a>
    <a href="https://tiktok.com" target="_blank" style="color:red;">
      <i class="fab fa-tiktok"></i>
    </a>
      </li>
    </ul>
   </div>

  <div id="footer-bottom">
    © 2025 Employee Management System. All rights reserved.
  </div>
</footer>


</body>
</html>
