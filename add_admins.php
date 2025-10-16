<?php
ob_start();
session_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}

$error = '';
$success = '';
$username = '';
$password = '';
$email = '';
$created_at = '';
$photo = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $created_at = trim($_POST['created_at'] ?? '');
    $photo = trim($_POST['photo'] ?? '');

    if (empty($username) || empty($password) || empty($email) || empty($created_at) || empty($photo)) {
        $error = "Please complete your details.";
    }else{
        try{
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT into tbladmins(username,password,email,created_at,photo) values (?,?,?,?,?)");
            if($stmt->execute([$username,$hashed,$email,$created_at,$photo])) {
                $success = "An Admin added successfully.";
                header('Location: admins.php');
                exit;
            }else{
                $error = "Failed to add an admin.";
            }
        }catch(PDOException $e){
            $error = "Error" . $e->getMessage();
        }
    }
}
 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add an Admin</title>
    <?php include("css.php"); ?>
 </head>
 <body>
    <?php include("admin_nav.php"); ?>
    <div class="form-admin">
        <a href="admins.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h1 class="admin-header">Add an Admin</h1>
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmAdmins" id="FrmAdmins">
            <label for="username">Username:</label>
            <input type="text" name="username" required value="<?php echo htmlspecialchars($username); ?>"><br>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>
            <div class="checkbox-wrap">
                <input type="checkbox" id="showPassword">
                <label for="showPassword">Show Password</label>
            </div>
            <label for="email">Email:</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($email); ?>"><br>
            <label for="created_at">Created At:</label>
            <input type="datetime-local" name="created_at" value="<?php echo htmlspecialchars($created_at); ?>" required>
            <label for="photo">Photo (e.g., images/admin1.jpg):</label>
            <input type="text" name="photo" required value="<?php echo htmlspecialchars($photo); ?>"><br>
            <div class="buttons">
                <button type="submit" class="add-btn" name="add" form="FrmAdmins">Add</button>
                <button type="reset" class="clear-btn" name="clear" form="FrmAdmins">Clear</button>
            </div>
        </form>
    </div>
    <?php include("js.php"); ?>
 </body>
 </html>