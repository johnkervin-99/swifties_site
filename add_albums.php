<?php 
session_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}

$error = '';
$success = '';
$title = '';
$cover = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $cover = trim($_POST['cover'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title)) {
        $error = "Title is required";
    }else{
        try{
            $stmt = $pdo->prepare("INSERT into tblalbums (title, cover, content) values (?,?,?)");
            if ($stmt->execute([$title,$cover,$content])){
                $success = "An Album added successfully.";
                header('Location: admin_albums.php');
                exit;
            }else{
                $error = "Failed to add an album.";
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
    <title>Add an Album</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("admin_nav.php"); ?>
    <div class="form-album">
    <a href="admin_albums.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h1 class="album-header">Add an Album</h1>
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmAlbums" id="FrmAlbums">
            <label for="title">Title:</label>
            <input type="text" name="title" required value="<?php echo htmlspecialchars($title); ?>"><br>
            <label for="cover">Cover Image Path (e.g., images/album-name.jpg):</label>
            <input type="text" name="cover" required value="<?php echo htmlspecialchars($cover); ?>"><br>
            <label for="content">Content:</label>
            <textarea name="content" id="" required><?php echo htmlspecialchars($content); ?></textarea><br>
            <div class="buttons">
                <button type="submit" class="add-btn" name="add" form="FrmAlbums">Add</button>
                <button type="reset" class="clear-btn" name="clear" form="FrmAlbums">Clear</button>
            </div>
        </form>
    </div>
    
</body>
</html>