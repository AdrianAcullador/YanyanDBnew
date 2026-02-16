<?php
session_start();
include 'Database.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            header("Location: Dashboard.php");
            exit();
    } else {
        $err = "Invalid Login";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <form method="POST">
            <h2>Login</h2>
            <?php if(isset($err)): ?>
                <p style="color:red;"><?php echo htmlspecialchars($err); ?></p>
            <?php endif; ?>
            <input type="text" name="username" placeholder="User" required>
            <input type="password" name="password" placeholder="Pass" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

