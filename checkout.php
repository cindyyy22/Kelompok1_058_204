<?php 
include 'config.php';


error_reporting(E_ALL);
ini_set('display_errors', 1);


if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}


if(!isset($_POST['event_id']) || !isset($_POST['qty'])){
    echo "Akses tidak valid!";
    exit;
}

$user_id = $_SESSION['user']['id'];
$event_id = $_POST['event_id'];
$qty = $_POST['qty'];


if($qty <= 0){
    echo "Jumlah tiket tidak valid!";
    exit;
}


$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id=$event_id"));

if(!$event){
    echo "Event tidak ditemukan!";
    exit;
}

$total = $event['price'] * $qty;


$ticket_code = "ETX-" . strtoupper(uniqid());


$query = mysqli_query($conn, "INSERT INTO orders 
(user_id,event_id,quantity,total_price,ticket_code) 
VALUES ($user_id,$event_id,$qty,$total,'$ticket_code')");

if(!$query){
    die("Error query: " . mysqli_error($conn));
}

$order_id = mysqli_insert_id($conn);


header("Location: payment.php?id=$order_id");
exit;
?>