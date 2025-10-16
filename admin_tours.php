<?php
ob_start();
session_start();
require_once "conn.php";

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}
try{
    $stmt = $pdo->query("SELECT tour_id, tour_name, venue, city, country, content, poster from tbltours order by tour_id");
    $tour_sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(PDOException $e){
    $error = "Error fetching the section of Tours: ". htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Her Tours</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("nav.php"); ?>
    <section class="tours" id="tours">
        <div class="tours-container">
            <div class="tour-header text-center">
                <h3>Her Tours</h3>
                <p>The Evolution of an Icon — One Stage at a Time</p>
            </div>
            <?php if(isset($error)): ?>
                <p class="error text-center"><i class="fa-solid fa-triangle-exclamation fa-flip-horizontal" style="color: #ff4255;"></i><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <a href="add_tours.php" class="add-btn"><i class="fa-solid fa-square-plus" style="color: #fd72ae;"></i>&nbsp; Add Her Tours</a><br>
            <a href="search_form.php" class="search-btn"><i class="fa-solid fa-magnifying-glass" style="color: #ff75b1;"></i>&nbsp; Search</a>
            <div class="row">
                <?php foreach($tour_sections as $index => $row): ?>
                    <div class="col-md-4">
                        <div class="tour-card">
                            <img src="<?php echo htmlspecialchars($row['poster']); ?>" alt="" class="tour-card-img">
                            <span class="tour-card-overlay">
                                <span class="tour-card-caption">
                                    <h1 class="tour-card-title"><?php echo htmlspecialchars($row['tour_name']); ?></h1>
                                    <div class="up-del-btn">
                                        <a class="update-btn" href="edit_tours.php?tour_id=<?php echo htmlspecialchars($row['tour_id']); ?>"><i class="fa-solid fa-pencil" style="color: #fd72ae;"></i>Update</a>
                                        <a class="delete-btn" onclick="return confirm('Are you sure you want to delete this tour?');" href="delete_tours.php?tour_id=<?php echo htmlspecialchars($row['tour_id']); ?>"><i class="fa-solid fa-trash" style="color: #fd72ae;"></i>Delete</a>
                                    </div>
                                    
                                    <p><?php echo htmlspecialchars($row['venue']); ?> <br><?php echo htmlspecialchars($row['city']) ?>, <?php echo htmlspecialchars($row['country']); ?></p>
                                </span>
                            </span>
                        </div>  
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if(empty($tour_sections)): ?>
                <div class="col-12">
                    <p class="text-center">No Records of her Tours Found.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>  
</body>
</html>
