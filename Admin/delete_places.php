<?php
session_start();
include "../config/db.php";

// حماية الصفحة
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// تحقق من وجود المعرف
if(isset($_GET['id'])){
     $id = $_GET['id'];
    
    $stmt = $conn->prepare("SELECT name FROM places WHERE place_id=?");
    $stmt->execute([$id]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);
    if($file && file_exists("../".$file['name'])){
        unlink("../".$file['name']); // حذف الملف فعليًا
    }

    // حذف السجل من قاعدة البيانات
    $stmt = $conn->prepare("DELETE FROM places WHERE place_id=?");
    $stmt->execute([$id]);
}

header("Location:adplaces.php");
exit();
?>