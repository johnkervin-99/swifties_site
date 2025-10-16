<?php 
ob_start();
session_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])) {
    header('Location: verify.php');
    exit;
}

if(!isset($_GET['admin_id']) || !is_numeric($_GET['admin_id'])){
    $_SESSION['error']  = "Invalid record ID.";
    header('Location: admins.php');
    exit;
}
$admin_id = (int)$_GET['admin_id'];
try{
    $stmt = $pdo->prepare("DELETE from tbladmins where admin_id = ?");
    $stmt->execute([$admin_id]);
    $_SESSION['success'] = "Album deleted successfully.";
}catch(PDOException $e){
    $_SESSION['error'] = "Error Deleting an Admin:". $e->getMessage();
}
header('Location: admins.php');
exit;
?>