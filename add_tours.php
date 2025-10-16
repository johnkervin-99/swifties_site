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
$tour_name = '';
$venue = '';
$city = '';
$country = '';
$content = '';
$poster = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $tour_name = trim($_POST['tour_name'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $poster = trim($_POST['poster'] ?? '') ;

    if(empty($tour_name)){
        $error = "Tour Name is required";
    }else{
        try{
            $stmt = $pdo->prepare("INSERT into tbltours (tour_name, venue, city, country, content, poster) values (?,?,?,?,?,?)");
            if ($stmt->execute([$tour_name, $venue, $city, $country, $content, $poster])){
                $success = "A Tour added successfully.";
                header('Location: admin_tours.php');
                exit;
            }else{
                $error = "Failed to add a Tour.";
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
    <title>Add a Tour</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("admin_nav.php"); ?>
    <div class="form-tours">
        <a href="admin_tours.php"><span class="back-btn"><i class="fa-solid fa-arrow-left" style="color: #ffebf4;"></i></span></a>
        <h1 class="tour-header">Add a Tour</h1>
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form action="" method="POST" name="FrmTours" id="FrmTours">
            <label for="tour_name">Tour Name:</label>
            <input type="text" name="tour_name" required value="<?php echo htmlspecialchars($tour_name); ?>"><br>
            <label for="venue">Venue:</label>
            <input type="text" name="venue" required value="<?php echo htmlspecialchars($venue); ?>"><br>
            <label for="city">City:</label>
            <input type="text" name="city" required value="<?php echo htmlspecialchars($city) ?>"><br>
            <label for="country">Country:</label>
            <input type="text" name="country" required value="<?php echo htmlspecialchars($country); ?>"><br>
            <label for="content"> Content:</label>
            <textarea name="content" id=""><?php echo htmlspecialchars($content); ?></textarea>
            <label for="poster">Poster Image Path (e.g., images/tour_name.jpg):</label>
            <input type="text" name="poster" required value="<?php echo htmlspecialchars($poster); ?>">
            <div class="buttons">
                <button type="submit" class="add-btn" name="add" form="FrmTours">Add</button>
                <button type="reset" class="clear-btn" name="clear" form="FrmTours">Clear</button>
            </div>
        </form>
    </div>
    
</body>
</html>