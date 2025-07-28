<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school_management";
$error_message = '';

// Create database connection
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Check if user is blocked
function isBlocked($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM login_attempts WHERE attempt_time > DATE_SUB(NOW(), INTERVAL 5 MINUTE) ORDER BY attempt_time DESC LIMIT 1");
    $stmt->execute();
    $attempt = $stmt->fetch();
    
    if ($attempt && $attempt['failed_attempts'] >= 3) {
        return true;
    }
    return false;
}

// Record failed attempt
function recordFailedAttempt($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM login_attempts WHERE attempt_time > DATE_SUB(NOW(), INTERVAL 5 MINUTE) ORDER BY attempt_time DESC LIMIT 1");
    $stmt->execute();
    $attempt = $stmt->fetch();
    
    if ($attempt) {
        $stmt = $pdo->prepare("UPDATE login_attempts SET failed_attempts = failed_attempts + 1 WHERE id = ?");
        $stmt->execute([$attempt['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO login_attempts (failed_attempts) VALUES (1)");
        $stmt->execute();
    }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isBlocked($pdo)) {
        $error_message = "Too many failed attempts. Try again in 5 minutes.";
    } else {
        $input_username = $_POST['username'];
        $input_password = $_POST['password'];
        
        // Check credentials
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
        $stmt->execute([$input_username, $input_password]);
        $admin = $stmt->fetch();
        
        if ($admin) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $input_username;
            
            // Reset failed attempts on successful login
            $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE attempt_time < DATE_SUB(NOW(), INTERVAL 5 MINUTE)");
            $stmt->execute();
            
            header('Location: registration.php');
            exit();
        } else {
            recordFailedAttempt($pdo);
            $error_message = "Invalid username or password!";
        }
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>School Management System - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="text-align: center; font-family: Arial; padding: 20px;">
    
    <div style="max-width: 300px; margin: 0 auto;">
        <h1>School Management System</h1>
        <h2>Admin Login</h2>
        
        <?php if ($error_message): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <p>
                <label>Username:</label><br>
                <input type="text" name="username" required style="padding: 8px; width: 200px;">
            </p>
            <p>
                <label>Password:</label><br>
                <input type="password" name="password" required style="padding: 8px; width: 200px;">
            </p>
            <p>
                <input type="submit" value="Login" style="padding: 10px 20px; background: blue; color: white; border: none;">
            </p>
        </form>
        
        <p><em>Use: admin / admin</em></p>
    </div>
    
</body>
</html>
