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
$album_id = isset($_GET['album_id']) ? (int)$_GET['album_id'] : 0;
$title = '';
$cover = '';
$content = '';

try{
    $stmt = $pdo->prepare("SELECT album_id, title, cover, content from tblalbums where album_id = ?");
    $stmt->execute([$album_id]);
    $row = $stmt->fetch();
    if($row) {
        $title = $row['title'];
        $cover = $row['cover'];
        $content = $row['content'];
    }else {
        $error = "Album not found.";
        header('Location: admin_albums.php');
        exit;
    }
}catch(PDOException $e){
    $error = "Error:". $e->getMessage();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $cover = trim($_POST['cover'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if(empty($title)){
        $error = "Title is required.";
    }else{
        try{
            $stmt = $pdo->prepare("UPDATE tblalbums set title = ?, cover = ?, content = ? where album_id = ?");
            if($stmt->execute([$title, $cover, $content, $album_id])){
                $success = "Album updated successfully.";
                header('Location: admin_albums.php');
                exit;
            }else{
                $error = "Failed to update an album. ";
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
    <title>Update an Album</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("admin_nav.php"); ?>
    <div class="form-album-container">
        <a href="admin_albums.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h2 class="album-header">Update an Album</h2>
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?> 
        <?php if($success): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmAlbums" id="FrmAlbums">
            <label for="title">Title:</label>
            <input type="text" name="title" required value="<?php echo htmlspecialchars($title); ?>"><br>
            <label for="cover">Cover Image Path (e.g., images/album-name.jpg):</label>
            <input type="text" name="cover" required value="<?php echo htmlspecialchars($cover); ?>"><br>
            <?php if (!empty($cover)): ?>
                <p class="current-img-path">Current Image: <br> <img src="<?php echo htmlspecialchars($cover); ?>" alt="" class="current-img"></p>
            <?php endif; ?>
            <label for="content">Content:</label>
            <textarea name="content" id="" required><?php echo htmlspecialchars($content); ?></textarea><br>

            <div class="buttons">
                <button type="submit" class="update-btn" name="update" form="FrmAlbums">Update</button>
                <button type="reset" class="reset-btn" name="reset">Reset</button>
            </div>
        </form>
    </div>
    
</body>
</html>