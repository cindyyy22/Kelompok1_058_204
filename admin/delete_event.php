<?php
include '../config.php';


if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id = (int) $_GET['id'];

mysqli_query($conn, "DELETE FROM events WHERE id=$id");

header("Location: dashboard.php");
exit;
?>