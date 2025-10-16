<?php
    session_start();
    if (!isset($_SESSION['username'])){
        header("Location: verify.php");
        exit;
    }
    require_once "conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <?php include("css.php") ?>
</head>
<body>
    <?php include("nav.php"); ?>
    <header id="home" class="header">
        <div class="header-content container">
            <h1 class="header-title">
                <span class="up">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            </h1>
            <p class="header-subtitle">
                Step into the spotlight of Taylor's World - fearless, bold, and unapologetically brilliant.
            </p>
        </div>
    </header>
</body>
</html>