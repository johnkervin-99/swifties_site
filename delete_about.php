<?php
session_start();
ob_start();
require_once 'conn.php';

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}

if(!isset($_GET['about_id']) || !is_numeric($_GET['about_id'])){
    $_SESSION['error'] = "Invalid record ID.";
    header('Location: admin_about.php');
    exit;
}

$about_id = (int)$_GET['about_id'];
try {
    $stmt = $pdo->prepare("DELETE from tblabout where about_id = ?");
    $stmt->execute([$about_id]);
    $_SESSION['success'] = "Record deleted successfully.";
} catch(PDOException $e){
    $_SESSION['error'] = "Error Deleting Record: " . $e->getMessage();
}
header('Location: admin_about.php');
exit;

?>