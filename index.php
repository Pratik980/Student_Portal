<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
    <style>
        :root {
            --primary: #6a3093;  /* Rich dark purple */
            --secondary: #d4a017;  /* Dark golden yellow */
            --dark: #1a103d;      /* Deep violet for contrast */
            --light: #f5f0ff;     /* Soft purple tinted white */
            --gray: #6c757d;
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
            position: sticky;
            top: 0;
            z-index: 100;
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
            margin: 0;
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
        }
        
        .hero {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
            background-image: radial-gradient(circle at 10% 20%, rgba(212, 160, 23, 0.05) 0%, rgba(106, 48, 147, 0.03) 90%);
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--dark);
            font-weight: 800;
        }
        
        .hero p {
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            color: var(--gray);
            line-height: 1.7;
        }
        
        .btn {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            padding: 0.8rem 2rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(106, 48, 147, 0.2);
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn:hover {
            background-color: #5a287d;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(106, 48, 147, 0.3);
        }
        
        .btn-secondary {
            background-color: var(--secondary);
            color: var(--dark);
            margin-left: 1rem;
            box-shadow: 0 4px 12px rgba(212, 160, 23, 0.3);
        }
        
        .btn-secondary:hover {
            background-color: #c09015;
            box-shadow: 0 6px 16px rgba(212, 160, 23, 0.4);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .feature {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }
        
        .feature h3 {
            color: var(--primary);
            margin-top: 0;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .feature h3::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--secondary);
            margin-right: 0.75rem;
        }
        
        .feature p {
            color: var(--gray);
            line-height: 1.7;
            margin-bottom: 0;
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            text-align: center;
            padding: 2rem 0;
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
            
            nav {
                margin-top: 1rem;
                gap: 1rem;
            }
            
            .hero {
                padding: 2rem 1rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .btn-container {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }
            
            .btn {
                width: 100%;
            }
            
            .btn-secondary {
                margin-left: 0;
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
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <section class="hero">
            <h1>Welcome to Student Portal</h1>
            <p>Manage your academic profile, update personal details, and access important resources all in one place with our modern, intuitive platform.</p>
            <div class="btn-container">
                <a href="register.php" class="btn">Get Started</a>
                <a href="login.php" class="btn btn-secondary">Login Now</a>
            </div>
        </section>
        
        <section class="features">
            <div class="feature">
                <h3>Easy Registration</h3>
                <p>Create your account quickly with our streamlined process and start using the portal immediately to access all features.</p>
            </div>
            
            <div class="feature">
                <h3>Profile Management</h3>
                <p>Update your personal information, academic details, and preferences anytime with our user-friendly interface.</p>
            </div>
            
            <div class="feature">
                <h3>Secure Access</h3>
                <p>Your data is protected with industry-standard security measures including encryption and multi-factor authentication.</p>
            </div>
        </section>
    </div>
    
    <footer>
        <p>&copy; 2025 Student Portal | Pratik Chaudhary</p>
    </footer>
</body>
</html>