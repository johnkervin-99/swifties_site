<?php 
ob_start();
session_start();
require_once 'conn.php';

if (!isset($_SESSION['username'])){
    header('location: verify.php');
    exit;
}

$error = '';
$success = '';
$about_id = isset($_GET['about_id']) ? (int)$_GET['about_id'] : 0;
$title = '';
$overview = '';
$last_updated = date('Y-m-d');

try{
    $stmt = $pdo->prepare("SELECT about_id, title, overview, last_updated from tblabout where about_id = ?");
    $stmt->execute([$about_id]);
    $row = $stmt->fetch();
    if ($row) {
        $title = $row['title'];
        $overview = $row['overview'];
        $last_updated = $row['last_updated'];
    } else {
        $error = "Record not found.";
        header('Location: admin_about.php');
        exit;
    }
}catch (PDOException $e){
    $error = "Error:". $e->getMessage();
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $overview = trim($_POST['overview'] ?? '');
    $last_updated = trim($_POST['last_updated'] ?? '');

    if (empty($overview)){
        $error = "Overview is required.";
    }else{
        try{
            $stmt = $pdo->prepare("UPDATE tblabout set title = ?, overview = ?, last_updated = ? where about_id = ?");
            if ($stmt->execute([$title, $overview, $last_updated, $about_id])){
                $success = "Record Updated Successfully.";
                header('Location: admin_about.php');
                exit;
            }else {
                $error = "Failed to update record.";
            }
        }catch(PDOException $e) {
            $error = "Error: ". $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update a Record About Her</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("admin_nav.php"); ?>
    <div class="form-about-container">
        <a href="admin_about.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h2 class="about-header">Update a Record About Her</h2>
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if($success): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmAbout" id="FrmAbout">
            <label for="title">Title:</label>
            <input type="text" name="title" required value="<?php echo htmlspecialchars($title); ?>"><br>
            <label for="overview">Overview:</label>
            <textarea name="overview" id="" required><?php echo htmlspecialchars($overview);?></textarea><br>
            <label for="last_updated">Last Updated:</label>
            <input type="datetime-local" name="last_updated" value="<?php echo htmlspecialchars($last_updated); ?>" required><br>

            <div class="buttons">
                <button type="submit" class="update-btn" name="update" form="FrmAbout">Update</button>
                <button type="reset" class="reset-btn" name="reset">Reset</button>
            </div>
        </form>
    </div>
    
</body>
</html>