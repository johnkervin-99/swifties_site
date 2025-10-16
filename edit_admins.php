<?php
ob_start();
session_start();
require_once "conn.php";

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}

$error = '';
$success = '';
$admin_id = isset($_GET['admin_id']) ? (int)$_GET['admin_id'] : 0;
$username = '';
$password = '';
$email = '';
$created_at = '';
$photo = '';

try{
    $stmt = $pdo->prepare("SELECT admin_id,username,password,email,created_at,photo from tbladmins where admin_id = ?");
    $stmt->execute([$admin_id]);
    $row = $stmt->fetch();
    if($row){
        $username = $row['username'];
        $password = $row['password'];
        $email = $row['email'];
        $created_at = $row['created_at'];
        $photo = $row['photo'];
    }else{
        $error = "Admin not Found";
        header('Location: admins.php');
        exit;
    }
}catch(PDOException $e){
    $error = "Error: ". $e->getMessage();
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $photo = trim($_POST['photo'] ?? '');

    if (empty($username) || empty($password) || empty($email) || empty($created_at) || empty($photo)) {
        $error = "Please complete your details.";
    }else{
        try{
            $stmt = $pdo->prepare("UPDATE tbladmins set username = ?, password = ?, email = ?, created_at = ?, photo = ? where admin_id = ?");
            if($stmt->execute([$username, $password, $email, $created_at, $photo, $admin_id])){
                $success = "Admin updated successfully.";
                header('Location: admins.php');
                exit;
            }else{
                $error = "Failed to update an album. ";
            }
        }catch(PDOException $e){
            $error = "Error". $e->getMessage();
        }
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update an Admin</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("admin_nav.php"); ?>
    <div class="form-admin-container">
        <a href="admin.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h1 class="admin-header">Update an Admin</h1>
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if($success): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmAdmins" id="FrmAdmins">
            <label for="username">Username:</label>
            <input type="text" name="username" required value="<?php echo htmlspecialchars($username); ?>"><br>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required value="<?php echo htmlspecialchars($password); ?>"><br>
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
            <?php if(!empty($photo)): ?>
                <p class="current-img-path">Current Photo: <br> <img class="current-img" src="<?php echo htmlspecialchars($photo); ?>" alt=""></p>
            <?php endif; ?>
            <div class="buttons">
                <button type="submit" class="update-btn" name="update" form="FrmAdmins">Update</button>
                <button type="reset" class="reset-btn" name="reset" form="FrmAdmins">Reset</button>
            </div>
        </form>
    </div>
    <?php include("js.php"); ?>
</body>
</html>