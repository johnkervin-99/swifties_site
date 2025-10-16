<?php
session_start();
ob_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}

if(!isset($_GET['album_id']) || !is_numeric($_GET['album_id'])){
    $_SESSION['error'] = "Invalid record ID.";
    header('Location: admin_albums.php');
    exit;
}

$album_id = (int)$_GET['album_id'];
try{
    $stmt = $pdo->prepare("DELETE from tblalbums where album_id = ?");
    $stmt->execute([$album_id]);
    $_SESSION['success'] = "Album deleted successfully.";
} catch(PDOException $e) {
    $_SESSION['error'] = "Error Deleting Record: ". $e->getMessage();
}
header('Location: admin_albums.php');
exit;
?>