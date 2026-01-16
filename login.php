<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $login_time = date('Y-m-d H:i:s');

    // Check if user already exists
    $check_query = "SELECT * FROM login_users WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // User exists → verify password
        $user = mysqli_fetch_assoc($check_result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            
            // Update last login time for user
            $update_query = "UPDATE login_users SET last_login = '$login_time' WHERE id = " . $user['id'];
            mysqli_query($conn, $update_query);
            
            // Save login activity to database
            $activity_query = "INSERT INTO login_activity (user_id, email, login_time) 
                              VALUES (" . $user['id'] . ", '$email', '$login_time')";
            mysqli_query($conn, $activity_query);
            
            echo "<script>alert('Login successful!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        // User not found → insert new record
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $insert_query = "INSERT INTO login_users (email, password, created_at, last_login) 
                        VALUES ('$email', '$hashedPassword', '$login_time', '$login_time')";
        
        if (mysqli_query($conn, $insert_query)) {
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;
            
            // Save login activity to database
            $activity_query = "INSERT INTO login_activity (user_id, email, login_time) 
                              VALUES ($user_id, '$email', '$login_time')";
            mysqli_query($conn, $activity_query);
            
            echo "<script>alert('New user added & logged in successfully!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error saving user: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sania Henna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Favicon -->
    <link rel="icon" href="img/core-img/leaf.png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Dosis', sans-serif;
        }

        :root {
            --primary-color: #70c745;
            --secondary-color: #303030;
            --text-color: #707070;
            --light-bg: #f2f4f5;
        }

        body {
            background-color: var(--light-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(rgba(112, 199, 69, 0.8), rgba(48, 48, 48, 0.8));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(rgba(112, 199, 69, 0.8), rgba(48, 48, 48, 0.8)), url('img/index-img/portfolio-img/img-1.jpg');
            background-size: 200px;
            opacity: 0.3;
        }

        .login-left-content {
            position: relative;
            z-index: 2;
        }

        .login-left h2 {
            font-size: 32px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .login-left p {
            font-size: 18px;
            line-height: 1.6;
        }

        .login-right {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header h2 {
            color: var(--secondary-color);
            font-size: 28px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .login-header p {
            color: var(--text-color);
            font-size: 16px;
        }

        .login-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--secondary-color);
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 1px solid #e1e1e1;
            border-radius: 5px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(112, 199, 69, 0.2);
            outline: none;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 42px;
            color: var(--text-color);
            font-size: 18px;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .login-btn:hover {
            background-color: #5da83a;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: var(--secondary-color);
        }

        /* Success Message */
        .success-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: var(--primary-color);
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 1000;
        }

        /* Database Info */
        .database-info {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #4caf50;
            font-size: 14px;
            color: var(--secondary-color);
        }

        .database-info h4 {
            color: var(--secondary-color);
            margin-bottom: 10px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .database-info h4 i {
            color: #4caf50;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                max-width: 500px;
            }
            
            .login-left {
                padding: 30px 20px;
            }
            
            .login-right {
                padding: 30px;
            }
        }

        @media (max-width: 480px) {
            .login-left h2 {
                font-size: 24px;
            }
            
            .login-left p {
                font-size: 16px;
            }
            
            .login-header h2 {
                font-size: 24px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-right {
            animation: fadeIn 0.8s ease-out;
        }

        .login-left {
            animation: fadeIn 0.8s ease-out 0.2s both;
        }
    </style>
</head>
<body>
    <!-- Login Page -->
    <div class="login-container">
        <div class="login-left">
            <div class="login-left-content">
                <h2>Welcome to Sania Henna</h2>
                <p>Sign in to access your account and explore our premium collection of natural henna products, herbal hair oils, and beauty essentials.</p>
            </div>
        </div>
        
        <div class="login-right">
            <div class="login-header">
                <h2>Login to Your Account</h2>
                <p>Enter your credentials to access your account</p>
            </div>
            
            <form class="login-form" id="loginForm" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="login-btn">Login</button>
                
                <div class="database-info">
                    <h4><i class="fas fa-database"></i> Login Activity Tracking</h4>
                    <p>Your login time is being saved to the database for security purposes.</p>
                </div>
                
                 <div class="register-link">
                 <p>Don't have an account? <a href="register.php">Register here</a></p>
                 </div>

            </form>
        </div>
    </div>

    <!-- Success Message -->
    <div class="success-message" id="successMessage">
        <i class="fas fa-check-circle"></i> Login successful! Redirecting to home page...
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            // Simple validation
            if (!email || !password) {
                alert('Please fill in all fields');
                return;
            }
            
            // Show success message
            const successMessage = document.getElementById('successMessage');
            successMessage.style.display = 'block';
            
            // Submit the form
            this.submit();
        });

        // Add some interactive effects
        document.querySelectorAll('.form-group input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.classList.remove('focused');
                }
            });
        });
    </script>
</body>
</html>