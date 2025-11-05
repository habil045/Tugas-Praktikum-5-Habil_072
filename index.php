<?php
session_start();

// Data akun
$users = [
    'Admin' => 'pass@admiN1',
    'Anita' => 'pass@anitA2',
    'Sapta' => 'pass@saptA3',
    'laras' => '12345' // contoh tambahan akun sendiri
];

// Jika form dikirim
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial; text-align: center; margin-top: 80px; }
        .container { border: 1px solid #333; width: 300px; margin: auto; padding: 20px; border-radius: 10px; }
        input { width: 90%; padding: 8px; margin: 5px; }
        header, footer { background-color: #f2f2f2; padding: 10px; }
    </style>
</head>
<body>

<header><h3>HEADER</h3></header>

<div class="container">
    <h3>Login</h3>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="submit" name="login" value="Login">
    </form>
</div>

<footer><h3>FOOTER</h3></footer>

</body>
</html>
