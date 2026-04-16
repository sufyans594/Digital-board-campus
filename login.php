<?php
session_start();
include 'db.php';

// Handle Login Logic
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin_panel.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | CampusBoard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary: #9061F9; 
            --primary-dark: #7c3aed; 
            --bg: #F8F9FF; 
            --text-main: #1e293b; 
            --border: #e2e8f0; 
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            background: var(--bg); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            background-image: radial-gradient(circle at 20% 20%, #efeeff 0%, transparent 40%), radial-gradient(circle at 80% 80%, #f5f3ff 0%, transparent 40%); 
        }
        
        .login-container { width: 100%; max-width: 400px; padding: 20px; }
        
        /* --- FIXED BACK BUTTON --- */
        .back-home { 
            display: inline-block; 
            text-decoration: none; 
            color: var(--primary); 
            font-weight: 700; 
            font-size: 0.9rem; 
            margin-bottom: 20px; 
            transition: 0.2s; 
            cursor: pointer; 
        }
        .back-home:hover { transform: translateX(-5px); color: var(--primary-dark); }
        
        .login-card { 
            background: white; 
            padding: 40px; 
            border-radius: 24px; 
            border: 1px solid var(--border); 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); 
        }
        
        .login-card h2 { font-size: 1.75rem; font-weight: 800; margin-bottom: 8px; color: var(--text-main); }
        .login-card p { color: #64748b; font-size: 0.95rem; margin-bottom: 30px; }
        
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
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(144, 97, 249, 0.1); }
        
        .btn-login { 
            width: 100%; 
            background: var(--primary); 
            color: white; 
            border: none; 
            padding: 14px; 
            border-radius: 12px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: 0.3s; 
            margin-top: 10px; 
            box-shadow: 0 10px 15px -3px rgba(144, 97, 249, 0.3); 
        }
        .btn-login:hover { background: var(--primary-dark); transform: translateY(-2px); }
        
        .error-msg { 
            background: #fef2f2; 
            color: #b91c1c; 
            padding: 12px; 
            border-radius: 10px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            margin-bottom: 20px; 
            text-align: center; 
            border: 1px solid #fee2e2; 
        }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="index.html" class="back-home">← Back to Website</a>
        
        <div class="login-card">
            <h2>Admin Login</h2>
            <p>Enter your credentials to manage notices.</p>
            
            <?php if (isset($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter admin username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter Password" required>
                </div>
                <button type="submit" name="login" class="btn-login">Sign In</button>
            </form>
        </div>
    </div>
</body>
</html>