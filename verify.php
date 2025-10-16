<?php
    session_start();
    $error = '';

    if (isset($_POST["login"])){
        require_once "conn.php";

        try {
            $username = $_POST['username'];
            $inputPass = $_POST['password'];

            $sql = "SELECT * from tbladmins where username = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username]);
            $row = $stmt->fetch();

            if ($row){
               $storedHashedPassword = $row['password'];

               if (password_verify($inputPass, $storedHashedPassword)) {
                    $_SESSION['username'] = $username;
                    header('Location: admin_index.php');
                    exit;
               } else{
                $error = "Invalid username and/or password.";
               }
            }else {
                $error = "Invalid username and/or password.";
            }
        }
        catch(PDOException $e){
            $error = "Database error:". $e->getMessage();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login as Admin</title>
    <?php include("css.php"); ?>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if ($error): ?>
            <p class="error"><i class="fa-solid fa-triangle-exclamation fa-flip-horizontal" style="color: #ff4255;"></i> &nbsp; <?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <div class="login-form">
            <form action="" method="POST">
                <div class="username-area">
                <label for="username">Username </label>
                <input type="text" name="username" id="username" required><br>
                </div>
                <label for="password">Password </label>
                <input type="password" name="password" id="password" required><br>
                <input type="checkbox" id="showPassword">
                <label for="showPassword">Show Password</label><br><br>
                <button type="submit" name="login">Login</button>&nbsp; &nbsp;
                <div class="guest-button">
                    <a href="guest_index.php" class="guess-link">
                        <i class="fa-solid fa-house-user" style="color: #fd72ae;"></i>
                        <span class="as-guest">Continue as Guest</span>
                    </a>
                </div>
                
            </form>
        </div>
    </div>
    <?php include("js.php"); ?>
</body>
</html>