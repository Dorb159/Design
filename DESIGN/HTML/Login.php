<?php
include $_SERVER['DOCUMENT_ROOT'] . '/sad/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $s_id = trim($_POST['s_id']);
    $password = trim($_POST['password']);
    
    if (!empty($s_id) && !empty($password)) {
        // Query user
        $query = "SELECT * FROM users WHERE s_id = '$s_id' AND status = 'active' LIMIT 1";
        $result = mysqli_query($con, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['s_id'] = $user['s_id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect based on role
                switch ($user['role']) {
                    case 'admin':
                        header("Location: admin-dashboard.php");
                        break;
                    case 'faculty':
                        header("Location: faculty/dashboard.php");
                        break;
                    case 'student':
                    default:
                        header("Location: Student-dashboard.php");
                        break;
                }
                exit;
            } else {
                $error = "Invalid password. Try your last name (capitalized).";
            }
        } else {
            $error = "Student ID not found or account is inactive.";
        }
    } else {
        $error = "Please enter both Student ID and Password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - College Portal</title>
    <link rel="stylesheet" href="/DESIGN/CSS/login.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-brand">
                <div class="auth-logo">SC </div>
                <h1>Student College</h1>
                <p>Excellence in Education</p>
            </div>
            
            <div class="auth-features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Secure Access</h3>
                        <p>Your data is protected with enterprise-grade security</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Fast & Reliable</h3>
                        <p>Access your information anytime, anywhere</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>24/7 Support</h3>
                        <p>We're here to help you succeed</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="auth-right">
            <div class="auth-form-wrapper">
                <div class="form-header">
                    <h2>Welcome Back</h2>
                    <p>Login to access your account</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger show"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form" id="loginForm">
                    <div class="form-group">
                        <label for="s_id">
                            Student ID <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="s_id" 
                            name="s_id" 
                            class="form-control"
                            placeholder="SCC-26-0000001"
                            value="<?php echo isset($_POST['s_id']) ? htmlspecialchars($_POST['s_id']) : ''; ?>"
                            required
                            autofocus
                        >
                        <div class="error-message" id="sid-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            Password <span class="required">*</span>
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                        <div class="form-help">Default password is your last name (capitalized)</div>
                        <div class="error-message" id="password-error"></div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        Login
                    </button>
                </form>
                
                <div class="form-footer">
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="js/validation.js"></script>
</body>
</html>
