<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student Portal</title>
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
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo-container {
            display: flex;
            flex-direction: column;
            text-align: left;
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
        
        nav {
            display: flex;
            gap: 1.5rem;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 0;
            position: relative;
            transition: all 0.3s ease;
        }
        
        nav a:hover {
            color: var(--secondary);
        }
        
        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--secondary);
            transition: width 0.3s ease;
        }
        
        nav a:hover::after {
            width: 100%;
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
            flex: 1;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        .info-card, .update-card {
            background-color: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .profile-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .profile-pic-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin-bottom: 1.5rem;
        }
        
        .profile-pic {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary);
            box-shadow: 0 4px 12px rgba(106, 48, 147, 0.2);
            transition: all 0.3s ease;
        }
        
        .profile-pic-container:hover .profile-pic {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(106, 48, 147, 0.3);
        }
        
        .profile-info {
            width: 100%;
        }
        
        .profile-info h2 {
            margin-top: 0;
            color: var(--primary);
            font-size: 1.5rem;
            text-align: center;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary);
            margin-bottom: 1.5rem;
        }
        
        .info-item {
            display: flex;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background-color: var(--light);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .info-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .info-content {
            flex-grow: 1;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
        }
        
        .info-value {
            color: var(--gray);
            font-size: 0.95rem;
        }
        
        .update-form h3 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            text-align: center;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 1em;
            padding-right: 2.5rem;
        }
        
        .form-group input:focus, 
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(106, 48, 147, 0.1);
        }
        
        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-btn {
            width: 100%;
            padding: 0.75rem;
            background-color: var(--light);
            color: var(--dark);
            border: 1px dashed var(--gray);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .file-upload-btn:hover {
            background-color: #eae2ff;
            border-color: var(--primary);
        }
        
        .file-upload input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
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
        
        .logout-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .logout-link a {
            color: var(--danger);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .logout-link a:hover {
            color: #c82333;
            text-decoration: none;
            transform: translateX(5px);
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }
        
        footer p {
            margin: 0;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                padding: 1rem;
            }
            
            .logo-container {
                text-align: center;
                margin-bottom: 1rem;
            }
            
            nav {
                justify-content: center;
                gap: 1rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-pic-container {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-container">
                <div class="logo">Student Portal</div>
                <div class="tagline">Your gateway to academic success</div>
            </div>
            <nav>
                <a href="home.php"><i class="fas fa-home"></i> Home</a>
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="dashboard-grid">
            <!-- Left Side - Student Information -->
            <div class="info-card">
                <div class="profile-header">
                    <div class="profile-pic-container">
                        <img src="images/<?php echo $user['profile_photo']; ?>" class="profile-pic" alt="">
                    </div>
                    <div class="profile-info">
                        <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Email</div>
                                <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Phone</div>
                                <div class="info-value"><?php echo htmlspecialchars($user['phone']); ?></div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Course</div>
                                <div class="info-value"><?php echo htmlspecialchars($user['course']); ?></div>
                            </div>
                        </div>
                        
    
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Update Form -->
            <div class="update-card">
                <div class="update-form">
                    <h3>Update Your Profile</h3>
                    <form action="update_profile.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="course">Course</label>
                            <select id="course" name="course" required>
                                <option value="<?php echo htmlspecialchars($user['course']); ?>" selected><?php echo htmlspecialchars($user['course']); ?></option>
                                <option value="" disabled>───────────────</option>
                                
                                <!-- School of Computer Science -->
                                <optgroup label="School of Computer Science">
                                    <option value="Bachelor of Computer Science">Bachelor of Computer Science</option>
                                    <option value="Bachelor of Computer Science (AI)">BCompSc (Artificial Intelligence)</option>
                                    <option value="Bachelor of Computer Science (Data Science)">BCompSc (Data Science)</option>
                                    <option value="Bachelor of Information Technology">Bachelor of IT</option>
                                    <option value="Bachelor of Software Engineering">Bachelor of Software Engineering</option>
                                    <option value="Bachelor of Cybersecurity">Bachelor of Cybersecurity</option>
                                    <option value="Diploma in Computer Science">Diploma in Computer Science</option>
                                    <option value="Master of Computer Science">Master of Computer Science</option>
                                    <option value="ITS64504 - Web Applications Programming">ITS64504 - Web Applications Programming</option>
                                </optgroup>
                                
                                <!-- School of Engineering -->
                                <optgroup label="School of Engineering">
                                    <option value="Bachelor of Electrical Engineering">Bachelor of Electrical Engineering</option>
                                    <option value="Bachelor of Mechanical Engineering">Bachelor of Mechanical Engineering</option>
                                    <option value="Bachelor of Civil Engineering">Bachelor of Civil Engineering</option>
                                </optgroup>
                                
                                <!-- School of Business -->
                                <optgroup label="School of Business">
                                    <option value="Bachelor of Business Administration">Bachelor of Business Admin</option>
                                    <option value="Bachelor of Commerce">Bachelor of Commerce</option>
                                    <option value="Bachelor of Accounting">Bachelor of Accounting</option>
                                </optgroup>
                                
                                <!-- Other Schools -->
                                <optgroup label="Other Programs">
                                    <option value="Bachelor of Medicine">Bachelor of Medicine</option>
                                    <option value="Bachelor of Laws">Bachelor of Laws</option>
                                    <option value="Bachelor of Psychology">Bachelor of Psychology</option>
                                    <option value="Bachelor of Arts">Bachelor of Arts</option>
                                </optgroup>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="profile_photo">Profile Photo</label>
                            <div class="file-upload">
                                <button type="button" class="file-upload-btn">
                                    <i class="fas fa-cloud-upload-alt"></i> Choose a file
                                </button>
                                <input type="file" id="profile_photo" name="profile_photo">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                </div>
                
                <div class="logout-link">
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout from your account
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Student Portal | Pratik Chaudhary</p>
    </footer>
</body>
</html>