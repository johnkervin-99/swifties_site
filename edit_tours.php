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
$tour_id = isset($_GET['tour_id']) ? (int)$_GET['tour_id'] : 0;
$tour_name = '';
$venue = '';
$city = '';
$country = '';
$content = '';
$poster = '';

try{
    $stmt = $pdo->prepare("SELECT tour_id, tour_name, venue, city, country, content, poster from tbltours where tour_id =?");
    $stmt->execute([$tour_id]);
    $row = $stmt->fetch();
    if($row){
        $tour_name = $row['tour_name'];
        $venue = $row['venue'];
        $city = $row['city'];
        $country = $row['country'];
        $content = $row['content'];
        $poster = $row['poster'];
    }else {
        $error = "Tour not Found.";
        header('Location: admin_tours.php');
        exit;
    }
}catch(PDOException $e){
    $error = "Error:". $e->getMessage();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $tour_name = trim($_POST['tour_name'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $poster = trim($_POST['poster'] ?? '');

    if(empty($tour_name)){
        $error = "Tour Name is Required.";
    }else{
        try{
            $stmt = $pdo->prepare("UPDATE tbltours set tour_name = ?, venue = ?, city = ?, country = ?, content = ?, poster = ? where tour_id = ?");
            if($stmt->execute([$tour_name, $venue, $city, $country, $content, $poster, $tour_id])){
                $success = "Tour updated successfully.";
                header('Location: admin_tours.php');
                exit;
            }else {
                $error = "Failed to update a tour. ";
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
    <title>Update a Tour</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("admin_nav.php"); ?>
    <div class="form-tour-container">
        <a href="admin_tours.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h3 class="tour-header">Update a Tour</h3>
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if($success): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmTours" id="FrmTours">
            <label for="tour_name">Tour Name:</label>
            <input type="text" name="tour_name" required value="<?php echo htmlspecialchars($tour_name); ?>"><br>
            <label for="venue">Venue:</label>
            <input type="text" name="venue" required value="<?php echo htmlspecialchars($venue); ?>"><br>
            <label for="city">City:</label>
            <input type="text" name="city" required value="<?php echo htmlspecialchars($city); ?>"> <br>
            <label for="country">Country:</label>
            <input type="text" name="country" required value="<?php echo htmlspecialchars($country); ?>"><br>
            <label for="content">Content:</label>
            <textarea name="content" id="" required><?php echo htmlspecialchars($content); ?></textarea><br>
            <label for="poster">Poster Image Path (e.g., images/tour_name.jpg):</label>
            <input type="text" name="poster" required value="<?php echo htmlspecialchars($poster); ?>"><br>
            <?php if(!empty($poster)): ?>
                <p class="current-img-path">Current Poster: <br> <img src="<?php echo htmlspecialchars($poster); ?>" alt="" class="current-img"></p><br>
            <?php endif; ?>
            <div class="button">
                <button type="submit" class="update-btn" name="update" form="FrmTours">Update</button>
                <button type="reset" class="reset-btn" name="reset" form="Frmtours">Reset</button>
            </div>
        </form>
    </div>
    
</body>
</html>