<?php
include 'db.php';

$message = "";
$messageClass = "";

if (isset($_POST['signup'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 

    // 1. Domain Validation
    if (!preg_match("/^[a-zA-Z0-9._%+-]+@stmu\.edu\.pk$/", $email)) {
        $message = "Invalid email! You must use your official university account.";
        $messageClass = "error-msg";
    } 
    // 2. Strict 4-character Password Validation
    else if (strlen($password) !== 4) {
        $message = "Password must be exactly 4 characters long.";
        $messageClass = "error-msg";
    }
    else {
        // 3. Check if username or email (admin_key) already exists
        $check = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username' OR admin_key='$email'");
        
        if (mysqli_num_rows($check) > 0) {
            $message = "Username or Email already registered!";
            $messageClass = "error-msg";
        } else {
            // 4. Insert into your table (id, admin_key, username, password)
            $sql = "INSERT INTO admins (username, admin_key, password) VALUES ('$username', '$email', '$password')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "Account created! Redirecting to login...";
                $messageClass = "success-msg";
                echo "<script>setTimeout(() => { window.location='login.php'; }, 2000);</script>";
            } else {
                $message = "Error: Could not register. Please try again.";
                $messageClass = "error-msg";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Signup | CampusBoard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #9061F9;
            --primary-dark: #7c3aed;
            --bg: #F8F9FF;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background: var(--bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: radial-gradient(circle at top right, #f3f4ff, transparent 40%),
                              radial-gradient(circle at bottom left, #faf5ff, transparent 40%);
        }

        .signup-container { width: 100%; max-width: 450px; padding: 20px; }

        .back-link {
            display: inline-block;
            text-decoration: none;
            color: var(--primary);
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .signup-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .signup-card h2 { font-size: 1.75rem; font-weight: 800; margin-bottom: 10px; color: var(--text-main); }
        .signup-card p { color: var(--text-muted); font-size: 0.95rem; margin-bottom: 30px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 8px; color: var(--text-main); }

        input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #fcfdfe;
            font-size: 1rem;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(144, 97, 249, 0.1);
        }

        .btn-signup {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 15px -3px rgba(144, 97, 249, 0.3);
        }

        .error-msg, .success-msg {
            padding: 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid;
        }

        .error-msg { background: #fef2f2; color: #b91c1c; border-color: #fee2e2; }
        .success-msg { background: #f0fdf4; color: #15803d; border-color: #dcfce7; }

        .footer-text { text-align: center; margin-top: 25px; font-size: 0.9rem; color: var(--text-muted); }
        .footer-text a { color: var(--primary); text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>

    <div class="signup-container">
        <a href="index.html" class="back-link">← Back to Home</a>
        
        <div class="signup-card">
            <h2>Teacher Signup</h2>
            <p>Please register your administrator account.</p>

            <?php if ($message != ""): ?>
                <div class="<?php echo $messageClass; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Choose a username" required>
                </div>

                <div class="form-group">
                    <label>Official Email</label>
                    <input type="email" 
                           name="email" 
                           placeholder="Enter Your Official Email" 
                           pattern=".+@stmu\.edu\.pk" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>PIN Code (4 Digits)</label>
                    <input type="password" 
                           name="password" 
                           placeholder="Enter PIN" 
                           minlength="4" 
                           maxlength="4" 
                           required>
                </div>

                <button type="submit" name="signup" class="btn-signup">Create Account</button>
            </form>

            <div class="footer-text">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>

</body>
</html>