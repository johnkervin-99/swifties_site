<?php
ob_start();
session_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}
try{
    $stmt = $pdo->query("SELECT about_id, title, overview, last_updated from tblabout order by about_id");
    $about_sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch (PDOException $e) {
    $error = "Error fetching the section of About: ". htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Her</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("nav.php"); ?>
    <section class="about" id="about">
        <div class="about-container">
            <div class="about-header text-center">
                <h2>About Her</h2>
                <p>Explore the journey, artistry, and global influence of a music icon</p>
            </div>
            <?php if (isset($error)): ?>
                <p class="error text-center"><i class="fa-solid fa-triangle-exclamation fa-flip-horizontal" style="color: #ff4255;"></i><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <a href="add_about.php" class="add-btn"><i class="fa-solid fa-square-plus" style="color: #fd72ae;"></i>&nbsp; Add Data</a> &nbsp;<br>
            <a href="search_form.php" class="search-btn"><i class="fa-solid fa-magnifying-glass" style="color: #ff75b1;"></i> &nbsp; Search</a>
            
            <div class="row g-4 text-center">
                <?php foreach ($about_sections as $index => $row): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="about-card">
                                <h3 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                                <div class="up-del-btn">
                                    <a class="update-btn" href="edit_about.php?about_id=<?php echo htmlspecialchars($row['about_id']); ?>"><i class="fa-solid fa-pencil" style="color: #fd72ae;"></i>Update</a>
                                    <a class="delete-btn" onclick="return confirm('Are you sure you want to delete this record?');" href="delete_about.php?about_id=<?php echo htmlspecialchars($row['about_id']); ?>"><i class="fa-solid fa-trash" style="color: #fd72ae;"></i>Delete</a>
                                </div>
                                <p class="card-text"><?php echo htmlspecialchars($row['overview']); ?></p>
                                <p class="card-footer">Last Updated: <?php echo htmlspecialchars($row['last_updated']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (empty($about_sections)): ?>
                    <div class="col-12">
                        <p class="text-center">No data about her found.</p>
                    </div>
            <?php endif; ?>
            <div class="stats-section text-center">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="stat-item">
                            <span class="stat-number">15</span>
                            <div class="stat-label">Albums</div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="stat-item animate">
                            <span class="stat-number">2006</span>
                            <div class="stat-label">Debut Year</div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="stat-item animate">
                            <span class="stat-number">6</span>
                            <div class="stat-label">Tours</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
</body>
</html>