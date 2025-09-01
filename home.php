<?php
session_start();
require 'includes/db.php';

// Redirect to login if not logged in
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
    <title>Home | Student Portal</title>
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
        
        .welcome-card {
            background-color: white;
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
            background-image: radial-gradient(circle at 10% 20%, rgba(212, 160, 23, 0.05) 0%, rgba(106, 48, 147, 0.03) 90%);
        }
        
        .welcome-card h2 {
            color: var(--dark);
            margin-top: 0;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .welcome-card p {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 2rem;
            line-height: 1.7;
        }
        
        .quick-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .quick-link {
            background-color: var(--primary);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(106, 48, 147, 0.2);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .quick-link:hover {
            background-color: #5a287d;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(106, 48, 147, 0.3);
        }
        
        .quick-link.secondary {
            background-color: var(--secondary);
            color: var(--dark);
            box-shadow: 0 4px 12px rgba(212, 160, 23, 0.3);
        }
        
        .quick-link.secondary:hover {
            background-color: #c09015;
            box-shadow: 0 6px 16px rgba(212, 160, 23, 0.4);
        }
        
        .quick-link i {
            font-size: 1rem;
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
            
            .welcome-card {
                padding: 2rem 1.5rem;
            }
            
            .quick-links {
                flex-direction: column;
                gap: 1rem;
            }
            
            .quick-link {
                width: 100%;
                justify-content: center;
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
        <div class="welcome-card">
            <h2>Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>!</h2>
            <p>You're logged in to the Student Portal. What would you like to do today?</p>
            
            <div class="quick-links">
                <a href="dashboard.php" class="quick-link">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
        
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Student Portal | Pratik Chaudhary</p>
    </footer>
</body>
</html>