<?php
session_start();
require_once 'conn.php';

if (!isset($_SESSION['username'])) {
    header('Location: verify.php');
    exit;
}

$error = '';
$success = '';
$title = '';
$overview = '';
$last_updated = date('Y-md-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $overview = trim($_POST['overview'] ?? '');
    $last_updated = trim($_POST['last_updated'] ?? '');

    if (empty($overview)) {
        $error = "Overview is required";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT into tblabout (title, overview, last_updated) values (?,?,?)");
            if ($stmt->execute([$title, $overview, $last_updated])){
                $success = "Record added successfully.";
                header('Location: admin_about.php');
                exit;
            } else {
                $error = "Failed to add record.";
            }
        } catch(PDOException $e) {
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
    <title>Add Data About Her</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("admin_nav.php"); ?>
    <div class="form-about">
        <a href="admin_about.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h1 class="about-header"> Add Data About Her</h1>
        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmAbout">
            <label for="title">Title:</label>
            <input type="text" name="title" required value="<?php echo htmlspecialchars($title); ?>"><br>
            <label for="overview">Overview:</label>
            <textarea name="overview" id="" required><?php echo htmlspecialchars($overview); ?></textarea><br>
            <label for="last_updated">Last Updated:</label>
            <input type="datetime-local" name="last_updated" value="<?php echo htmlspecialchars($last_updated); ?>" required>
            <div class="buttons">
                <input type="submit" class="add-btn" name="add" value="Add">
                <input type="reset" class="clear-btn" name="clear" value="Clear">
            </div>
        </form>
    </div>
    
</body>
</html>