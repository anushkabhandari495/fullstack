<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password before saving
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - LearnSpace</title>
</head>

<body>

    <h1>Create a LearnSpace Account</h1>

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

        <button type="submit">Register</button>

    </form>

    <br>

    <p>Already have an account? <a href="login.php">Login here</a></p>

    <a href="index.php">Back to LearnSpace</a>

</body>
</html>
