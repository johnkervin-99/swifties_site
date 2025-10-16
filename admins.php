<?php
ob_start();
session_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}
try{
    $stmt = $pdo->query("SELECT admin_id, username, password, email, created_at, photo from tbladmins order by admin_id");
    $admins_sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(PDOException $e){
    $error = "Error fetching the Records of Admins: ". htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admins</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("nav.php"); ?>
    <section class="admins" id="admins">
        <div class="admins-container">
            <div class="admin-header text-center">
                <h2>The Admins</h2>
                <p>Established in 2025</p>
            </div>
            <?php if(isset($error)): ?>
                <p class="error text-center"><i class="fa-solid fa-triangle-exclamation fa-flip-horizontal" style="color: #ff4255;"></i><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <a href="add_admins.php" class="add-btn"><i class="fa-solid fa-square-plus" style="color: #fd72ae;"></i>&nbsp; Add an Admin</a><br>
            <a href="search_form.php" class="search-btn"><i class="fa-solid fa-magnifying-glass" style="color: #ff75b1;"></i>&nbsp; Search</a>

            <div class="row">
                <?php foreach($admins_sections as $index => $row): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="admin-card">
                            <div class="admin-body">
                                <img class="admin-icon" src="<?php echo htmlspecialchars($row['photo' ?? 'admin1.jpg']); ?>" alt="">
                                <h2 class="admin-card-name"><?php echo htmlspecialchars($row['username']); ?></h2>
                                <a class="update-btn" href="edit_admins.php?admin_id=<?php echo htmlspecialchars($row['admin_id']); ?>"><i class="fa-solid fa-pencil" style="color: #fd72ae;"></i>Update</a>
                                <a class="delete-btn" onclick="return confirm('Are you sure you want to delete this album?');" href="delete_admins.php?admin_id=<?php echo htmlspecialchars($row['admin_id']); ?>"><i class="fa-solid fa-trash" style="color: #fd72ae;"></i>Delete</a>
                                <p class="admin-email"><?php echo htmlspecialchars($row['email']); ?></p>
                                <p class="admin-origin"><?php echo htmlspecialchars($row['created_at']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
</body>
</html>