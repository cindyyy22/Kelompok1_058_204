<?php 
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2><?php echo $data['title']; ?></h2>
    <p><?php echo $data['date']; ?> | <?php echo $data['location']; ?></p>
    <p>Harga: Rp <?php echo number_format($data['price']); ?></p>

    <form method="POST" action="checkout.php">
        <input type="hidden" name="event_id" value="<?php echo $data['id']; ?>">
        <input type="number" name="qty" class="form-control mb-3" placeholder="Jumlah tiket" required>
        <button class="btn btn-warning">Checkout</button>
    </form>
</div>

</body>
</html>