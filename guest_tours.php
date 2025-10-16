<?php
ob_start();
session_start();
require_once "conn.php";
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
            <div class="row">
                <?php foreach($tour_sections as $index => $row): ?>
                    <div class="col-md-4">
                        <div class="tour-card">
                            <img src="<?php echo htmlspecialchars($row['poster']); ?>" alt="" class="tour-card-img">
                            <span class="tour-card-overlay">
                                <span class="tour-card-caption">
                                    <h1 class="tour-card-title"><?php echo htmlspecialchars($row['tour_name']); ?></h1>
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
