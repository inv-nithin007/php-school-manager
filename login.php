<?php
session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school_management";
$error_message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];
    
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check credentials
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
        $stmt->execute([$input_username, $input_password]);
        $admin = $stmt->fetch();
        
        if ($admin) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $input_username;
            echo "<h2>Login Successful!</h2>";
            echo "<p>Welcome, " . $input_username . "!</p>";
            echo "<a href='login.php?logout=1'>Logout</a>";
            exit(); // ← ADD THIS LINE TO STOP HERE
        } else {
            $error_message = "Invalid username or password!";
        }
    } catch(PDOException $e) {
        $error_message = "Database error: " . $e->getMessage();
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Simple check: If already logged in, show friendly message

?>
<!DOCTYPE html>
<html>
<head>
    <title>School Management System - Login</title>
</head>
<body>
    <h1>School Management System</h1>
    <h2>Admin Login</h2>
    
    <?php if ($error_message): ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <p>
            <label>Username:</label><br>
            <input type="text" name="username" required>
        </p>
        <p>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </p>
        <p>
            <input type="submit" value="Login">
        </p>
    </form>
    
    <p><em>Use: admin / admin</em></p>
</body>
</html>
