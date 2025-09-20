<?php
// Database connection
$servername = "localhost";
$username = "root"; // Change this to your database username
$password = ""; // Change this to your database password
$dbname = "noteit_db"; // Change this to your database name

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $address = trim($_POST['address']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT); // Hash the password

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // Prepare SQL statement
    try {
        $sql = "INSERT INTO users (first_name, last_name, address, email, phone, username, password) 
                VALUES (:first_name, :last_name, :address, :email, :phone, :username, :password)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);

        // Execute the statement
        $stmt->execute();
        echo "Registration successful!";
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry error
            echo "Error: Email or username already exists.";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}

// Close the connection
$conn = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - NoteIt</title>
    <link rel="stylesheet" href="css/allpage.css">
    <link rel="stylesheet" href="css/Regs.css">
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

        <div class="Reg">
            <div class="rlog">
                <img src="images/mainreg.png" class="rf">
            </div>
            <div class="fr">
             <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">  
                <h1>Regist<span>ration</span></h1>
                <?php if(!empty($error)): ?>
                    <div style="color: red;"><?php echo $error; ?></div>
                <?php endif; ?>
                <div class="fg">
                    <label for="">First Name</label>
                    <input type="text" name="first_name" class="cm" required>
                </div>
                <div class="fg">
                    <label for="">Last Name</label>
                    <input type="text" name="last_name" class="cm" required>
                </div>
                <div class="fg">
                    <label for="">Address</label>
                    <input type="text" name="address" class="cm" required>
                </div>
                <div class="fg">
                    <label for="">Email</label>
                    <input type="email" name="email" class="cm" required>
                </div>
                <div class="fg">
                    <label for="">Phone Number</label>
                    <input type="tel" name="phone" class="cm" required>
                </div>
                <div class="fg">
                    <label for="">Username</label>
                    <input type="text" name="username" class="cm" required>
                </div>
                <div class="fg">
                    <label for="">Password</label>
                    <input type="password" name="password" class="cm" required>
                </div>
                <input type="submit" class="btn" value="Register">
             </form> 
        </div>
        </div>
    </div>
</body>
</html>