<?php
session_start();

// Handle logout - destroy session and redirect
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
$error_message = '';
$success_message = '';

// Create database connection
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle student registration - ONLY when it's not a logout request
if ($_SERVER['REQUEST_METHOD'] == 'POST' ) {
    $name = trim($_POST['name']);
    $reg_number = trim($_POST['registration_number']);
    $age = (int)$_POST['age'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    
    // Validation
    $errors = [];
    
    // Name validation
    if (strlen($name) < 2 || !preg_match("/^[a-zA-Z ]+$/", $name)) {
        $errors[] = "Name must be at least 2 characters and contain only letters";
    }
    
    // Registration number validation
    if (!preg_match("/^REG-\d{4}-\d{4}$/", $reg_number)) {
        $errors[] = "Registration number must be in format: REG-YYYY-NNNN";
    }
    
    // Age validation
    if ($age < 18 || $age > 25) {
        $errors[] = "Age must be between 18 and 25";
    }
    
    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Phone validation
    if (!preg_match("/^\d{10}$/", $phone)) {
        $errors[] = "Phone number must be exactly 10 digits";
    }
    
    // Course validation
    $valid_courses = ['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Biology'];
    if (!in_array($course, $valid_courses)) {
        $errors[] = "Invalid course selection";
    }
    
    // Check if registration number already exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM students WHERE registration_number = ?");
        $stmt->execute([$reg_number]);
        if ($stmt->fetch()) {
            $errors[] = "Registration number already exists";
        }
    }
    
    // If no errors, insert student
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO students (name, registration_number, age, email, phone, course) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $reg_number, $age, $email, $phone, $course]);
            $success_message = "Student registered successfully!";
            
            // Clear form data
            $name = $reg_number = $age = $email = $phone = $course = '';
        } catch(PDOException $e) {
            $error_message = "Registration failed: " . $e->getMessage();
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: Arial; padding: 20px;">
    <div style="max-width: 500px; margin: 0 auto;">
        <h1 style="text-align: center;">Student Registration</h1>
        <p>
            Welcome, <?php echo $_SESSION['admin_username']; ?>
        </p>
        
        <?php if ($error_message): ?>
            <div style="background: white; color: red; padding: 10px;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div style="background: white; color: green; padding: 10px;">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <!-- MAIN REGISTRATION FORM -->
        <form method="POST">
            <p>
                <label>Name:</label>
                <input type="text" name="name" required style="width: 100%; padding: 8px;" 
                       value="<?php echo isset($name) ? $name : ''; ?>">
            </p>
            
            <p>
                <label>Registration Number:</label>
                <input type="text" name="registration_number" required style="width: 100%; padding: 8px;"
                       placeholder="REG-2024-0001" value="<?php echo isset($reg_number) ? $reg_number : ''; ?>">
            </p>
            
            <p>
                <label>Age:</label>
                <input type="number" name="age" min="18" max="25" required style="width: 100%; padding: 8px;"
                       value="<?php echo isset($age) ? $age : ''; ?>">
            </p>
            
            <p>
                <label>Email:</label>
                <input type="email" name="email" required style="width: 100%; padding: 8px;"
                       value="<?php echo isset($email) ? $email : ''; ?>">
            </p>
            
            <p>
                <label>Phone Number:</label>
                <input type="text" name="phone" required style="width: 100%; padding: 8px;"
                       placeholder="10 digits only" value="<?php echo isset($phone) ? $phone : ''; ?>">
            </p>
            
            <p>
                <label>Course:</label>
                <select name="course" required style="width: 100%; padding: 8px;">
                    <option value="">Select Course</option>
                    <option value="Computer Science" <?php echo (isset($course) && $course == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                    <option value="Mathematics" <?php echo (isset($course) && $course == 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                    <option value="Physics" <?php echo (isset($course) && $course == 'Physics') ? 'selected' : ''; ?>>Physics</option>
                    <option value="Chemistry" <?php echo (isset($course) && $course == 'Chemistry') ? 'selected' : ''; ?>>Chemistry</option>
                    <option value="Biology" <?php echo (isset($course) && $course == 'Biology') ? 'selected' : ''; ?>>Biology</option>
                </select>
            </p>
            
            <p>
                <input type="submit" value="Register Student" style="padding: 12px 20px; background: green; color: white; border: none; width: 100%; cursor: pointer;">
            </p>
        </form>
        
        <!-- SIMPLE NAVIGATION LINKS (Alternative approach) -->
        <p>
            <a href="list.php" style="display: inline-block; padding: 12px 20px; background: blue; color: white; text-decoration: none; width: 100%; text-align: center; box-sizing: border-box;">List Students</a>
        </p>
        
        <p>
            <a href="?logout" style="display: inline-block; padding: 12px 20px; background: red; color: white;  width: 100%; text-align: center; box-sizing: border-box;">Logout</a>
        </p>
    </div>
</body>
</html>
