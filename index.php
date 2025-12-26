<?php
// Simple PHP search with prepared statements
$host = "localhost";
$user = "root";
$pass = "";
$db   = "testdb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$resultMessage = "";

if (isset($_POST['search'])) {
    $name = $_POST['username'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $resultMessage = "User found: " . $row['name'];
    } else {
        $resultMessage = "No user found!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Search Form</title>
</head>
<body>
    <h2>Search User</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Enter name to search" required>
        <button type="submit" name="search">Search</button>
    </form>

    <p><?php echo $resultMessage; ?></p>
</body>
</html>
