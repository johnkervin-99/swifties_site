<?php
ob_start();
session_start();
require_once "conn.php";

if(!isset($_SESSION['username'])){
    header('Location: verify.php');
    exit;
}

if(!isset($_GET['tour_id']) || !is_numeric($_GET['tour_id'])){
    $_SESSION['error'] = "Invalid Tour ID.";
    header('Location: admin_tours.php');
    exit;
}

$tour_id = (int)$_GET['tour_id'];
try{
    $stmt = $pdo->prepare("DELETE from tbltours where tour_id = ?");
    $stmt->execute([$tour_id]);
    $_SESSION['success'] = "Tour deleted successfully.";
}catch (PDOException $e){
    $_SESSION['error'] = "Error Deleteng a Tour:". $e->getMessage();
}
header('Location: admin_tours.php');
exit;
?>