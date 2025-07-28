<?php
session_start();
// Handle logout FIRST - before any other operations
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}
// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school_management";
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get all students
    $stmt = $pdo->prepare("SELECT * FROM students ORDER BY created_at DESC");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: Arial; padding: 20px;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="text-align: center;">Student List</h1>
        <p style="text-align: right;">
            Welcome, <?php echo $_SESSION['admin_username']; ?>
        </p>
        
        <?php if (empty($students)): ?>
            <p style="text-align: center; color: gray;">No students registered yet.</p>
        <?php else: ?>
            <table style="width: 100%;">
                <thead>
                    <tr style="background-color: gray;">
                        <th style="border: 2px solid black; padding: 12px; text-align: left;">Name</th>
                        <th style="border: 2px solid black; padding: 12px; text-align: left;">Reg No</th>
                        <th style="border: 2px solid black; padding: 12px; text-align: left;">Age</th>
                        <th style="border: 2px solid black; padding: 12px; text-align: left;">Email</th>
                        <th style="border: 2px solid black; padding: 12px; text-align: left;">Phone</th>
                        <th style="border: 2px solid black; padding: 12px; text-align: left;">Course</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td style="border: 2px solid black; padding: 12px;"><?php echo $student['name']; ?></td>
                            <td style="border: 2px solid black; padding: 12px;"><?php echo $student['registration_number']; ?></td>
                            <td style="border: 2px solid black; padding: 12px;"><?php echo $student['age']; ?></td>
                            <td style="border: 2px solid black; padding: 12px;"><?php echo $student['email']; ?></td>
                            <td style="border: 2px solid black; padding: 12px;"><?php echo $student['phone']; ?></td>
                            <td style="border: 2px solid black; padding: 12px;"><?php echo $student['course']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <!-- NAVIGATION BUTTONS -->
        <div style="margin-top: 20px;">
            <p>
                <a href="registration.php" style="display: inline-block; padding: 12px 20px; background: green; color: white;  margin-right: 10px; border-radius: 4px;">Register New Student</a>
                <a href="?logout" style="display: inline-block; padding: 12px 20px; background: red; color: white;  border-radius: 4px;">Logout</a>
            </p>
        </div>
    </div>
</body>
</html>
