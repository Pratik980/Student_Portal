<?php
session_start();
require 'includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = $_POST['course'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Set default profile photo
        $profile_photo = "default.png";

        try {
            $stmt = $pdo->prepare("INSERT INTO students (full_name, email, password, phone, course, profile_photo) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $hashedPassword, $phone, $course, $profile_photo]);
            
            $_SESSION['registration_success'] = true;
            header("Location: login.php");
            exit();
        } catch (PDOException $e) {
            $error = ($e->errorInfo[1] == 1062) ? "Email already exists!" : "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #6a3093;  /* Dark purple */
            --secondary: #d4a017;  /* Dark yellow */
            --dark: #1a103d;      /* Deep violet */
            --light: #f5f0ff;     /* Soft purple tint */
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --danger: #dc3545;
            --success: #28a745;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #4b1d7a 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }
        
        .logo {
            font-size: 2rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(to right, var(--secondary), #e8b020);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .tagline {
            font-size: 0.9rem;
            font-weight: 400;
            margin: 0.5rem 0 0;
            color: rgba(255, 255, 255, 0.9);
            letter-spacing: 0.5px;
        }
        
        .container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .register-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, #4b1d7a 100%);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .card-title {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(106, 48, 147, 0.1);
        }
        
        .input-icon {
            position: absolute;
            right: 12px;
            top: 42px;
            color: var(--gray);
        }
        
        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 42px;
            cursor: pointer;
            color: var(--gray);
            background: none;
            border: none;
            padding: 0;
        }
        
        .toggle-password:hover {
            color: var(--primary);
        }
        
        .btn {
            display: block;
            width: 100%;
            background-color: var(--primary);
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(106, 48, 147, 0.2);
        }
        
        .btn:hover {
            background-color: #5a287d;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(106, 48, 147, 0.3);
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--gray);
        }
        
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        
        .alert i {
            margin-right: 10px;
        }
        
        .alert-danger {
            color: var(--danger);
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            color: var(--success);
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
        }
        
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .form-check-input {
            margin-right: 10px;
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
        }
        
        .form-check-label {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .form-check-label a {
            color: var(--primary);
            text-decoration: none;
        }
        
        .form-check-label a:hover {
            text-decoration: underline;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 1em;
            padding-right: 2.5rem;
        }
        
        optgroup {
            font-weight: 500;
            color: var(--dark);
        }
        
        option {
            font-weight: 400;
            padding: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">Student Portal</div>
            <div class="tagline">Your gateway to academic success</div>
        </div>
    </header>
    
    <div class="container">
        <div class="register-card">
            <div class="card-header">
                <h2 class="card-title">Create Your Account</h2>
            </div>
            
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="registrationForm">
                    <div class="form-group">
                        <label for="full_name" class="form-label">Full Name</label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter your name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <div class="input-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter a number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="course" class="form-label">Course</label>
                        <select id="course" name="course" class="form-control" required>
                            <option value="" disabled selected>Select your course</option>
                            <optgroup label="School of Computer Science">
                                <option value="Bachelor of Computer Science">Bachelor of Computer Science</option>
                                <option value="Bachelor of Computer Science (Artificial Intelligence)">BCompSc (Artificial Intelligence)</option>
                                <option value="Bachelor of Computer Science (Data Science)">BCompSc (Data Science)</option>
                                <option value="Bachelor of Information Technology">Bachelor of Information Technology</option>
                                <option value="Bachelor of Software Engineering">Bachelor of Software Engineering</option>
                                <option value="Bachelor of Cybersecurity">Bachelor of Cybersecurity</option>
                                <option value="Diploma in Computer Science">Diploma in Computer Science</option>
                                <option value="Master of Computer Science">Master of Computer Science</option>
                            </optgroup>
                            <optgroup label="School of Engineering">
                                <option value="Bachelor of Electrical Engineering">Bachelor of Electrical Engineering</option>
                                <option value="Bachelor of Mechanical Engineering">Bachelor of Mechanical Engineering</option>
                                <option value="Bachelor of Civil Engineering">Bachelor of Civil Engineering</option>
                                <option value="Bachelor of Chemical Engineering">Bachelor of Chemical Engineering</option>
                            </optgroup>
                            <optgroup label="School of Business">
                                <option value="Bachelor of Business Administration">Bachelor of Business Administration</option>
                                <option value="Bachelor of Commerce">Bachelor of Commerce</option>
                                <option value="Bachelor of Accounting">Bachelor of Accounting</option>
                                <option value="Bachelor of Finance">Bachelor of Finance</option>
                                <option value="Bachelor of Marketing">Bachelor of Marketing</option>
                            </optgroup>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="password-container">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
                        <label for="terms" class="form-check-label">I agree to the <a href="#">Terms and Conditions</a></label>
                    </div>
                    
                    <button type="submit" class="btn">
                        <i class="fas fa-user-plus"></i> Register Now
                    </button>
                </form>
                
                <div class="login-link">
                    Already have an account? <a href="login.php">Log in here</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const icon = passwordField.nextElementSibling.querySelector('i');
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
        
        // Form validation
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const terms = document.getElementById('terms').checked;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (!terms) {
                e.preventDefault();
                alert('You must agree to the terms and conditions');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>