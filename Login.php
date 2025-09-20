<?php
// Start the session to track logged-in users
session_start();

// Database connection details
$servername = "localhost";
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "noteit_db"; // Your database name

// Connect to the database
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Cannot connect to the database: " . $e->getMessage());
}

// Check if the user is already logged in using a cookie
if (isset($_COOKIE['user_login']) && !isset($_SESSION['user_id'])) {
    $saved_username = $_COOKIE['user_login'];
    $query = $conn->prepare("SELECT id FROM users WHERE username = :username");
    $query->bindParam(':username', $saved_username);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // If the user exists, log them in automatically
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $saved_username;
        header("Location: Dash.php"); // Redirect to the dashboard
        exit();
    }
}

// Check if the login form was submitted
// Check if the login form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the username and password from the form
    $input_username = trim($_POST['username']);
    $input_password = trim($_POST['password']);
    $remember = isset($_POST['remember']); // Check if "Remember Me" is checked

    // Look for the user in the database
    $query = $conn->prepare("SELECT id, username, password FROM users WHERE username = :username");
    $query->bindParam(':username', $input_username);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_ASSOC);

    // Check if the user exists and the password is correct
    if ($user && password_verify($input_password, $user['password'])) {
        // Login successful! Set session variables
        $_SESSION['loggedin'] = true; // Set this session variable
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // If "Remember Me" is checked, set a cookie
        if ($remember) {
            setcookie('user_login', $input_username, time() + (30 * 24 * 60 * 60), "/"); // Cookie lasts 30 days
        }

        // Redirect to the dashboard
        header("Location: Dash.php");
        exit();
    } else {
        // If login fails, show an error message
        echo "Wrong username or password. Please try again.";
    }
}

// Close the database connection
$conn = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NoteIt</title>
    <link rel="stylesheet" href="css/allpage.css">
</head>
<body>
    <div class="wrap">
        <div class="navbar">
            <img src="images/NoteNav.jpg" class="logo">
            <ul>
                <li><a href="Home.php">HOME</a></li>
                <li><a href="Reg.php">REGISTER</a></li>
                <li><a href="Login.php">SIGN IN</a></li>
            </ul>
        </div>
        <div class="cont">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="h">
                    <h1>Note<span>It!</span></h1>
                </div>
                <div class="fr">
                    <label for="">Username</label>
                    <input type="text" name="username" class="control" required>
                    <div class="fr">
                        <label for="">Password</label>
                        <input type="password" name="password" class="control" required> 
                    </div>  
                    <?php if(!empty($error)): ?>
                        <div style="color: red;"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <div class="box">
                        <input type="checkbox"><span>Remember Me</span>
                    </div> 
                    <input type="submit" class="btn" value="SIGN IN">
                </div>
            </form>
        </div>
    </div>
</body>
</html>