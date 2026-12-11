
<?php
    include "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Screen - BSIT3D </title>
    
    <!-- SEO Optimization -->
    <meta name="description" content="Login Screen - Spark Admin Premium Bootstrap 5 Admin Dashboard Template">
    <meta name="author" content="Spark Admin Team">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.ico">
    
    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="assets/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/libs/bootstrap-icons/bootstrap-icons.css">
    
    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/main.css">
    <!-- jQuery library -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>

</head>
<body>

    <!-- ==========================================
         START: Authentication Container & Login Card
         ========================================== -->
    <div class="login-wrapper">
        <!-- Glowing background shapes for modern visual appearance -->
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>
        
        <!-- Main centered login card -->
        <div class="login-card">
            
            <!-- Brand Identity -->
            <a href="index.html" class="login-brand text-decoration-none">
                <!-- <i class="bi bi-asterisk"></i> -->
                <img src="assets/images/cite.png" width="100" height="90">
                <span>BSIT3D Admin</span>
            </a>
            
            <p class="login-subtitle">Please register to access your dashboard.</p>
            
            <div id="error-message" style="color: red; display: none;"></div>   
            <div id="success-message" style="color: green; display: none;"></div>   
            
            <!-- Login Form --> 
            <form id="loginForm" action="#" method="POST" class="login-form">
                
                <!-- Student ID -->
                <div class="login-form-group">
                    <label for="stud_id" class="login-form-label">Student ID</label>
                    <div class="login-input-group">
                        <i class="bi bi-person-badge input-icon"></i>
                        <input type="text" id="stud_id" name="stud_id" class="login-input" placeholder="Enter Student ID" required>
                    </div>
                </div>

                <!-- Full name -->
                <div class="login-form-group">
                    <label for="name" class="login-form-label">Full name</label>
                    <div class="login-input-group">
                        <i class="bi bi-person-fill input-icon"></i>
                        <input type="text" id="name" name="name" class="login-input" placeholder="Enter Full name (LN, GN, MI.)" required>
                    </div>
                </div>

                <!-- Email Input Group -->
                <div class="login-form-group">
                    <label for="username" class="login-form-label">Username</label>
                    <div class="login-input-group">
                        <i class="bi bi-person-square input-icon"></i>
                        <input type="text" id="username" name="username" class="login-input" placeholder="Enter Username" required>
                    </div>
                </div>
                
                <!-- Password Input Group -->
                <div class="login-form-group">
                    <label for="password" class="login-form-label">Password</label>
                    <div class="login-input-group">
                        <i class="bi bi-shield-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="login-input login-input-password" placeholder="••••••••" required>
                        <button type="button" class="password-toggle-btn" id="toggle-password" aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                
               
                <!-- Submit Button -->
                 
                <button type="submit" name="submit" class="btn-login" >
                    <span>Register</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>
           
            <script>
            $(document).ready(function() {
                // Handle the form submission with jQuery
                $('#loginForm').on('submit', function(event) {
                    event.preventDefault();

                    // Clear any previous error messages
                    $('#error-message').hide();
                    $('#success-message').hide();

                    var username = $('#username').val();
                    var password = $('#password').val();
                    var stud_id = $('#stud_id').val();
                    var name = $('#name').val();

                    // AJAX request
                    $.ajax({
                        url: 'register_add.php', // Send the request to the same page 
                        type: 'POST',
                        data: {
                            //javascript:html,
                            username: username,
                            password: password,
                            stud_id: stud_id,
                            name: name
                        },
                        success: function(response) {
                            if (response === 'success') {
                                // If login is successful, redirect to dashboard
                                // window.location.href = 'dashboard.php';
                                // Registration Successful in .show
                                $('#success-message').text("Wow sumakses ka!").show();
                            } else {
                                // Display error message
                                // Registration Failed in .show
                                $('#error-message').text("Hindi ka pasado!").show();
                            }
                        }
                    });
                });
            });
        </script>
            <!-- Footer Link -->
            <p class="login-footer-text">
                Back to <a href="index.php" id="link-register">Login</a>
            </p>
            
        </div>
    </div>
    <!-- END: Authentication Container -->

    <!-- Local Bootstrap bundle -->
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Authentication interactions script -->
    <script src="assets/js/auth.js"></script>
</body>
</html>
