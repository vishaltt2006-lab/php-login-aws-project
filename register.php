
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8) {
        $message = "Enter valid details. Password must be 8+ characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (username,email,password)
                 VALUES (:username,:email,:password)"
            );

            $stmt->execute([
                'username' => $username,
                'email' => $email,
                'password' => $hash
            ]);

            $message = "Registration successful. Please login.";
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $message = "Email already registered.";
            } else {
                error_log($e->getMessage());
                $message = "Registration failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Create Account</h2>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password"
               placeholder="Password (8+ characters)" required>
        <button type="submit">Register</button>
    </form>

    <p>Already registered?
        <a href="index.php">Login</a>
    </p>
</div>
</body>
</html>

