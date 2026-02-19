<?php
include $_SERVER['DOCUMENT_ROOT'] . '/DESIGN/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
 
    // AUTO FORMAT INPUTS
    $fullname      = properCase($_POST['fullname']);       // Delima, Rhexzel Pellerin
    $mobile        = trim($_POST['mobile']);
    $guardian_name = properCase($_POST['guardian_name']);  // Mother / Father
    $address       = strtoupper(trim($_POST['address'])); // ADDRESS CAPS
    $role          = 'student'; // <-- Explicitly set role

    // Validation
    $errors = [];
    
    // Validate fullname format (should contain comma)
    if (empty($fullname)) {
        $errors[] = "Full name is required";
    } elseif (strpos($fullname, ',') === false) {
        $errors[] = "Full name must be in format: Last Name, First Name Middle Name";
    }
    
    // Validate mobile number
    if (empty($mobile)) {
        $errors[] = "Mobile number is required";
    } elseif (!preg_match('/^[0-9]{10,11}$/', $mobile)) {
        $errors[] = "Mobile number must be 10-11 digits";
    }
    
    // Check if mobile already exists
    $check_mobile = mysqli_query($con, "SELECT id FROM users WHERE mobile='$mobile'");
    if (mysqli_num_rows($check_mobile) > 0) {
        $errors[] = "Mobile number already registered";
    }
    
    // Validate guardian name
    if (empty($guardian_name)) {
        $errors[] = "Guardian name is required";
    }
    
    // Validate address
    if (empty($address)) {
        $errors[] = "Address is required";
    }

    if (empty($errors) && !empty($fullname) && !empty($mobile)) {

        // Extract LAST NAME (before comma)
        $lastname = trim(explode(",", $fullname)[0]);

        // Password = Capitalized Lastname (hashed)
        $password = password_hash($lastname, PASSWORD_DEFAULT);

        // Insert student data including role
        $query = "INSERT INTO users (password, fullname, mobile, guardian_name, address, role)
                  VALUES ('$password', '$fullname', '$mobile', '$guardian_name', '$address', '$role')";
        
        if (mysqli_query($con, $query)) {
            // Get auto-increment ID
            $last_id = mysqli_insert_id($con);

            // Generate SCC ID
            $year = date("y");
            $number = str_pad($last_id, 7, "0", STR_PAD_LEFT);
            $s_id = "SCC-$year-$number";

            // Update s_id
            $update = "UPDATE users SET s_id='$s_id' WHERE id='$last_id'";
            mysqli_query($con, $update);

            $success = "Registration successful! Your Student ID is: <strong>$s_id</strong><br>Your password is your last name (capitalized). Please login.";
            
            // Clear form
            $_POST = [];
        } else {
            $error = "Registration failed. Please try again.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - College Portal</title>
    <link rel="stylesheet" href="/DESIGN/CSS/register.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-brand">
                <div class="auth-logo">SC</div>
                <h1>Student College</h1>
                <p>Excellence in Education</p>
            </div>
            
            <div class="auth-features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Academic Excellence</h3>
                        <p>Access courses, grades, and academic resources</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Financial Aid</h3>
                        <p>Manage scholarships, grants, and payments</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Stay Connected</h3>
                        <p>Get real-time notifications and updates</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="auth-right">
            <div class="auth-form-wrapper">
                <div class="form-header">
                    <h2>Student Registration</h2>
                    <p>Create your account to get started</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger show"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success show"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form" id="registrationForm">
                    <div class="form-group">
                        <label for="fullname">
                            Full Name <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="fullname" 
                            name="fullname" 
                            class="form-control"
                            placeholder="Last Name, First Name Middle Name"
                            value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>"
                            required
                        >
                        <div class="form-help">Format: Last Name, First Name Middle Name (e.g., Delima, Rhexzel Pellerin)</div>
                        <div class="error-message" id="fullname-error"></div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="mobile">
                                Mobile Number <span class="required">*</span>
                            </label>
                            <input 
                                type="tel" 
                                id="mobile" 
                                name="mobile" 
                                class="form-control"
                                placeholder="09123456789"
                                value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>"
                                maxlength="11"
                                required
                            >
                            <div class="error-message" id="mobile-error"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="guardian_name">
                                Guardian Name <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="guardian_name" 
                                name="guardian_name" 
                                class="form-control"
                                placeholder="Mother/Father Name"
                                value="<?php echo isset($_POST['guardian_name']) ? htmlspecialchars($_POST['guardian_name']) : ''; ?>"
                                required
                            >
                            <div class="error-message" id="guardian-error"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">
                            Complete Address <span class="required">*</span>
                        </label>
                        <textarea 
                            id="address" 
                            name="address" 
                            class="form-control"
                            placeholder="Street, Barangay, City, Province"
                            rows="3"
                            required
                        ><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        <div class="error-message" id="address-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <div class="alert alert-info show">
                            <strong>Note:</strong> Your initial password will be your last name (capitalized). 
                            Please change it after your first login for security.
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        Create Account
                    </button>
                </form>
                
                <div class="form-footer">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="js/validation.js"></script>
</body>
</html>
