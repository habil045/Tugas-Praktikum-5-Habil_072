<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Makanan Khas</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body { font-family: Arial; }
        header, footer { background-color: #f2f2f2; padding: 10px; text-align: center; }
        .sidebar { width: 200px; float: left; background: #ddd; height: 200px; padding: 10px; }
        .content { margin-left: 220px; padding: 20px; }
        a { display: block; padding: 5px; text-decoration: none; color: black; }
        a:hover { background-color: #bbb; }
    </style>
</head>
<body>

<header>
    <h3>Makanan Khas</h3>
    <p>Hi, <?php echo $_SESSION['username']; ?></p>
</header>

<div class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="makanan.php">Makanan Khas</a>
    <a href="logout.php">Keluar</a>
</div>

<div class="content">
    <h3>Ini adalah halaman Makanan Khas</h3>
</div>

<footer><h3>FOOTER</h3></footer>

</body>
</html>
