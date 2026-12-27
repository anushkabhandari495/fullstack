<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user in the database
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([
        trim($_POST['username'] ?? '')
    ]);

    $user = $stmt->fetch();

    // Check the entered password
    if (
        $user &&
        password_verify(
            $_POST['password'] ?? '',
            $user['password']
        )
    ) {

        // Create a new session ID
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - LearnSpace</title>
</head>

<body>

    <h1>Login to LearnSpace</h1>

    <?php if ($error): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post">

        <label>Username:</label><br>
        <input type="text" name="username" placeholder="Username" required>

        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" placeholder="Password" required>

        <br><br>

        <button type="submit">Login</button>

    </form>

    <br>

    <p>Don't have an account? <a href="register.php">Register here</a></p>

    <a href="index.php">Back to LearnSpace</a>

</body>
</html>
