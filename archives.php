<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: Login.php");
    exit();
}

// Get username from session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// Database connection
$db = new mysqli("localhost", "root", "", "noteit_db");
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$user_id = $_SESSION['user_id'];

// Handle note deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $db->real_escape_string($_GET['delete_id']);
    $sql = "DELETE FROM notes WHERE id = ? AND user_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle unarchive toggle
if (isset($_GET['unarchive_id'])) {
    $unarchive_id = $db->real_escape_string($_GET['unarchive_id']);
    $sql = "UPDATE notes SET archived = 0 WHERE id = ? AND user_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ii", $unarchive_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch all archived notes
$sql = "SELECT * FROM notes WHERE user_id = ? AND archived = 1 ORDER BY created_at DESC";
$stmt = $db->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoteIt! Archives</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f5f6fa;
        }

        .wrap {
            width: 280px;
            background: linear-gradient(135deg, #28C294, #1a8f70);
            display: flex;
            flex-direction: column;
            padding: 30px;
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .wrap h1 {
            font-size: 42px;
            text-align: center;
            padding-bottom: 20px;
        }

        .wrap span {
            color: #ffd700;
        }

        .wrap ul {
            list-style: none;
            flex-grow: 1;
        }

        .wrap ul li {
            margin: 15px 0;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .wrap ul li a {
            text-decoration: none;
            color: white;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .wrap i {
            font-size: 24px;
        }

        .wrap ul li:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        .user {
            display: flex;
            align-items: center;
            padding: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            margin-top: auto;
        }

        .user .circle {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            margin-right: 15px;
        }

        .user p {
            font-size: 16px;
            line-height: 1.4;
        }

        .header {
            flex: 1;
            padding: 30px;
            background: white;
        }

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .head h2 {
            font-size: 32px;
            color: #2c3e50;
        }

        .search1 {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search1 input {
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            width: 300px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .search1 input:focus {
            border-color: #28C294;
            outline: none;
            box-shadow: 0 0 5px rgba(40,194,148,0.3);
        }

        .notes-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: flex-start;
        }

        .notes1 {
            width: 380px;
            background: #E8E4C9;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
            min-height: 200px;
        }

        .notes1:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        .notes1 h3 {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .notes1 p {
            font-size: 16px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            word-wrap: break-word;
        }

        .foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
        }

        .date {
            font-size: 14px;
            color: #999;
        }

        .option {
            cursor: pointer;
            font-size: 24px;
            color: #666;
            padding: 5px;
            position: relative;
        }

        .option:hover {
            color: #28C294;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background: white;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            top: 100%;
            right: 0;
            min-width: 120px;
        }

        .dropdown-menu span {
            display: block;
            padding: 8px 12px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dropdown-menu .delete {
            color: #e74c3c;
        }

        .dropdown-menu .unarchive {
            color: #3498db;
        }

        .dropdown-menu span:hover {
            background: #f8f8f8;
        }

        .dropdown-menu .delete:hover {
            color: #c0392b;
        }

        .dropdown-menu .unarchive:hover {
            color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="sidenav">
            <h1>Note<span>It!</span></h1>
            <ul>
                <li><a href="dash.php"><i class='bx bxs-note'></i>All Notes</a></li>
                <li><a href="favorites.php"><i class='bx bx-heart'></i>Favorites</a></li>
                <li><a href="archives.php"><i class='bx bxs-file-archive'></i>Archives</a></li>
                <li><a href="Home.php"><i class='bx bx-log-in-circle bx-rotate-90'></i>Logout</a></li>
            </ul>
            <div class="user">
                <div class="circle"></div>
                <p>Hi <?php echo htmlspecialchars($username); ?>! <br>Welcome Back</p>
            </div>
        </div>
    </div>

    <div class="header">
        <div class="head">
            <h2>Archives</h2>
            <div class="search1">
                <input type="text" placeholder="Search archived notes...">
            </div>
        </div>

        <div class="notes-container">
            <?php while ($note = $result->fetch_assoc()): ?>
                <div class="notes1" data-note-id="<?php echo $note['id']; ?>">
                    <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                    <p><?php echo htmlspecialchars($note['content']); ?></p>
                    <div class="foot">
                        <div class="date"><?php echo date('F d, Y', strtotime($note['created_at'])); ?></div>
                        <div class="option" onclick="toggleDropdown(event, <?php echo $note['id']; ?>)">...</div>
                        <div class="dropdown-menu" id="dropdown-menu-<?php echo $note['id']; ?>">
                            <span class="unarchive" onclick="unarchiveNote(<?php echo $note['id']; ?>)">Unarchive</span>
                            <span class="delete" onclick="deleteNote(<?php echo $note['id']; ?>)">Delete</span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        function toggleDropdown(event, noteId) {
            event.stopPropagation();
            const dropdown = document.getElementById(`dropdown-menu-${noteId}`);
            const isVisible = dropdown.style.display === 'block';
            
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });

            dropdown.style.display = isVisible ? 'none' : 'block';

            document.addEventListener('click', function hideDropdown(e) {
                if (!dropdown.contains(e.target) && e.target.className !== 'option') {
                    dropdown.style.display = 'none';
                    document.removeEventListener('click', hideDropdown);
                }
            });
        }

        function deleteNote(noteId) {
            if (confirm('Are you sure you want to delete this note?')) {
                window.location.href = `?delete_id=${noteId}`;
            }
        }

        function unarchiveNote(noteId) {
            if (confirm('Are you sure you want to unarchive this note?')) {
                window.location.href = `?unarchive_id=${noteId}`;
            }
        }
    </script>
</body>
</html>

<?php
$stmt->close();
$db->close();
?>