<?php
ob_start();
session_start();
require_once 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You can search something about her</title>
    <?php include("css.php"); ?>
</head>
<body>
    <?php include("nav.php"); ?>
    <section class="search" id="search">
        <div class="search-container">
            <div class="search-header text-center">
                <h1>Search Feature</h1>
                <p>You can search something about her</p>
            </div>
            <?php if(isset($error)): ?>
                <p class="error text-center"><i class="fa-solid fa-triangle-exclamation fa-flip-horizontal" style="color: #ff4255;"></i><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <form action="" method="POST">
                <input type="text" name="key" class="type-search" placeholder="Search about Taylor Swift.." value="<?php echo isset($_POST['key']) ? htmlspecialchars($_POST['key']) : ''; ?>" required aria-label="Search Term">
                <button type="submit" name="search" class="btn-search"><i class="fa-solid fa-magnifying-glass" style="color: white;"></i>&nbsp; Search</button>
            </form>
        </div>
    </section>
    
    <?php
    if(isset($_POST['search'])){
        $key = $_POST['key'];
        $items_per_page = 6;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $items_per_page;    
        $is_admin = isset($_SESSION['username']) && !empty($_SESSION['username']);

        function generate_pagination($total_items, $items_per_page, $page, $table){
            $total_pages = ceil($total_items / $items_per_page);
            $output = '<nav><ul class="pagination">';
            for($i = 1; $i <= $total_pages; $i++){
                $active = $i == $page ? 'active' : '';
                $output .= "<li class='page-item $active'><a class='page-link' href='?page=$i&table=$table'>$i</a></li>";
            }
            $output .= '</ul></nav>';
            return $output;
        }
        $results = [];
        $total_results = 0;
        try{
            $sql = "
                (SELECT 
                    admin_id AS id, 
                    username AS title,
                    email AS detail, 
                    'Admin' AS result_type,
                    photo
                FROM tbladmins 
                WHERE username LIKE :key OR email LIKE :key)
                    
                    UNION ALL
                    
                (SELECT
                    about_id AS id,
                    title,
                    overview AS detail,
                    'About' AS result_type,
                    '' AS photo
                FROM tblabout
                WHERE title LIKE :key OR overview LIKE :key)
                
                UNION ALL
                
                (SELECT 
                    album_id AS id,
                    title,
                    content AS detail,
                    'Album' AS result_type,
                    cover AS photo
                FROM tblalbums
                WHERE title LIKE :key OR content LIKE :key)
                
                UNION ALL
                
                (SELECT
                    tour_id AS id,
                    tour_name AS title,
                    venue as detail,
                    'Tour' AS result_type,
                    poster AS photo
                FROM tbltours
                WHERE tour_name LIKE :key OR venue LIKE :key OR city LIKE :key OR country LIKE :key)
                
                ORDER BY title ASC
                LIMIT :limit OFFSET :offset
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':key', "%$key%", PDO::PARAM_STR);
            $stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $count_sql = "
                SELECT SUM(totaL) FROM (
                    (SELECT COUNT(*) as total FROM tbladmins WHERE username LIKE :key OR email LIKE :key)
                    UNION ALL
                    (SELECT COUNT(*) as total FROM tblabout WHERE title LIKE :key OR overview LIKE :key)
                    UNION ALL
                    (SELECT COUNT(*) as total FROM tblalbums WHERE title LIKE :key OR content LIKE :key)
                    UNION ALL
                    (SELECT COUNT(*) as total FROM tbltours WHERE tour_name LIKE :key OR venue LIKE :key OR city LIKE :key OR country LIKE :key)
                ) AS combined_counts
            ";
            $count_stmt = $pdo->prepare($count_sql);
            $count_stmt->execute(['key' => "%$key%"]);
            $total_results = $count_stmt->fetchColumn();
            
        }catch(PDOException $e){
            $error = "Database error: Unable to fetch admins.";
        } 
    ?>
    <section class="search-results" id="search-results">
        <div class="search-result-container">
            <?php if(!empty($results)): ?>
                <div class="row">
                    <?php foreach ($results as $row): ?>
                        <?php
                            $update_link = '#';
                            $delete_link = '#';
                            $id_param = 'id';
                            switch($row['result_type']){
                                case 'Admin':
                                    $id_param = 'admin_id';
                                    $update_link = "edit_admins.php?{$id_param}=" . htmlspecialchars($row['id']);
                                    $delete_link = "delete_admin.php?{$id_param}=" . htmlspecialchars($row['id']);
                                    break;
                                case 'Album':
                                    $id_param = "album_id;";
                                    $update_link = "edit_albums.php?{$id_param}=" . htmlspecialchars($row['id']);
                                    $delete_link = "delete_albums.php?{$id_param}=". htmlspecialchars($row['id']);
                                    break;
                                case 'About':
                                    $id_param = "about_id";
                                    $update_link = "edit_about.php?{$id_param}=" . htmlspecialchars($row['id']);
                                    $delete_link = null;
                                    break;
                                case 'Tour':
                                    $id_param = "tour_id";
                                    $update_link = "edit_tours.php?{$id_param}=" . htmlspecialchars($row['id']);
                                    $delete_link = "delete_tours.php?{$id_param}=" . htmlspecialchars($row['id']);
                            }      
                        ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="result-card">
                                <div class="result-body">
                                    <?php if($row['result_type'] !== 'About' &&  !empty($row['photo'])): ?>
                                    <img src="<?php echo htmlspecialchars($row['photo']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="result-icon">
                                    <?php endif; ?>
                                    <h2 class="result-card-name"><?php echo htmlspecialchars($row['title']); ?></h2>
                                    <p><?php echo htmlspecialchars($row['detail']); ?></p>
                                    <?php if($is_admin): ?>
                                        <div class="action-btn">
                                            <a class="update-btn" href="<?php echo $update_link; ?>"><i class="fa-solid fa-pencil"></i> Update</a>
                                            <?php if($delete_link): ?>
                                            <a class="delete-btn" href="<?php echo $delete_link; ?>"><i class="fa-solid fa-trash"></i> Delete</a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;; ?>
                </div>
            <?php endif; ?>
            <?php 
                if(isset($total_results) && $total_results > 0): { 
                echo generate_pagination($total_results, $items_per_page, $page, $key); 
                }
            ?> 

            <?php elseif ($stmt->rowCount() == 0): ?>
            <p class="text-center">No results found for "<?php echo htmlspecialchars($key); ?>"</p>    
            <?php endif; ?>
        </div>
    </section> 
    <?php } ?>
    
</body>
</html>