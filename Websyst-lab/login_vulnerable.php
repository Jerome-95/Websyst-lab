<?php

require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'] ?? '';

    $sql = "SELECT * FROM users
            WHERE username = '$username'";

    $row = $pdo->query($sql)->fetch();

    if ($row) {
        $message = "Matched User: " . $row['username'];
    } else {
        $message = "No Match.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Demo</title>
</head>
<body>

<h2>Vulnerable Login</h2>

<form method="POST">
    <input
        type="text"
        name="username"
        placeholder="Username"
        required>

    <button type="submit">
        Check
    </button>
</form>

<p>
<?php echo htmlspecialchars($message); ?>
</p>

</body>
</html>