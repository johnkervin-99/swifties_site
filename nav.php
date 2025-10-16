<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
$is_admin = isset($_SESSION['username']) && !empty ($_SESSION['username']);
?>
<nav>
    <div class="nav-container">
        <div class="logo">
            <a href="<?php echo $is_admin ? 'admin_index.php' : 'guest_index.php';?>">
                <img src="images/whitelogo.png" alt="Taylor Swift">
            </a>
        </div>
        <ul class="nav-list">
            <?php if($is_admin): ?>
            <li><a href="admin_index.php">Home</a></li>
            <li><a href="admin_about.php">About</a></li>
            <li><a href="admin_albums.php">Albums</a></li>
            <li><a href="admin_tours.php">Tours</a></li>
            <li><a href="admins.php">Admins</a></li>
            <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
            <li><a href="guest_index.php">Home</a></li>
            <li><a href="guest_about.php">About</a></li>
            <li><a href="guest_albums.php">Albums</a></li>
            <li><a href="guest_tours.php">Tours</a></li>
            <li><a href="verify.php"><i class="fa-solid fa-sign-in-alt" style="color: #fd72ae;"></i> Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<style>
    .logo{
        position: relative;
    }
    .logo img{
        height: 90px;
        width: auto;
        margin-top: -30px;
        margin-bottom: -30px;
        transition: transform .3s ease;
    }
    .logo img:hover{
        transform: scale(1.05);
    }
    nav{
        position: fixed;
        width: 100%;
        z-index: 999;
        background-color: rgba(244, 203, 141, 0.4);
        backdrop-filter: blur(5px);
        padding: 8px 0;
        box-shadow: 0 2px 20px rgba(0,0,0,.1);
    }
    .nav-container{
        max-width: 1200px;
        margin: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 2rem;
    }
    .nav-list{
        list-style: none;
        display: flex;
        gap: 1.5rem;
        margin: 0;
        padding: 0;
    }
    .nav-list li{
        position: relative;
    }
    .nav-list li a{
        text-decoration: none;
        color: #fff;
        font-weight: 100;
        font-size: 1.3rem;
        transition: all .3s ease;
        line-height: 55px;
    }
    .nav-list li::after{
        content: '';
        width: 0%;
        height: 2px;
        background: #dd8e39;
        display: block;
        margin: auto;
        transition: .3s;
    }
    .nav-list li:hover::after{
        width: 100%;    
    }
    .nav-list li a:hover{
        color: #dd8e39;
        transform: translateY(-2px);
    }
</style>