<?php
ob_start();
session_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}
try{
    $stmt = $pdo->query("SELECT album_id, title, cover, content from tblalbums order by album_id");
    $album_sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(PDOException $e){
    $error = "Error fetching the section of Albums: ". htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Her Albums</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("nav.php"); ?>
    <section class="albums" id="album">
        <div class="albums-container">
            <div class="album-header text-center">
                <h2>Her Albums</h2>
                <p>Every Era. Every Emotion. One Iconic Discography.</p>
            </div>
            <?php if (isset($error)): ?>
                <p class="error text-center"><i class="fa-solid fa-triangle-exclamation fa-flip-horizontal" style="color: #ff4255;"></i><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <a href="add_albums.php" class="add-btn"><i class="fa-solid fa-square-plus" style="color: #fd72ae;"></i>&nbsp; Add an Album</a><br>
            <a href="search_form.php" class="search-btn"><i class="fa-solid fa-magnifying-glass" style="color: #ff75b1;"></i>&nbsp; Search</a>

            <div class="row">
                <?php foreach ($album_sections as $index => $row): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="album-card">
                            <div class="album-body">
                                <img src="<?php echo htmlspecialchars($row['cover'] ?? 'about-ts-2.jpg'); ?>" alt="<?php echo htmlspecialchars($row['title'] ?? 'Untitled Album'); ?>" class="album-icon">
                                <h4 class="album-card-title"><?php echo htmlspecialchars($row['title']); ?></h4>
                                <a class="update-btn" href="edit_albums.php?album_id=<?php echo htmlspecialchars($row['album_id']); ?>"><i class="fa-solid fa-pencil" style="color: #fd72ae;"></i>Update</a>
                                <a class="delete-btn" onclick="return confirm('Are you sure you want to delete this album?');" href="delete_albums.php?album_id=<?php echo htmlspecialchars($row['album_id']); ?>"><i class="fa-solid fa-trash" style="color: #fd72ae;"></i>Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if(empty($album_sections)): ?>
                <div class="col-12">
                    <p class="text-center">No Album Found.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
</body>
</html>