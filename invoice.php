<?php 
include 'config.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT orders.*, events.title 
FROM orders 
JOIN events ON orders.event_id = events.id
WHERE orders.id=$id
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2>Invoice</h2>

    <div class="card bg-secondary p-4">
        <p><strong>Event:</strong> <?php echo $data['title']; ?></p>
        <p><strong>Jumlah:</strong> <?php echo $data['quantity']; ?></p>
        <p><strong>Total:</strong> Rp <?php echo number_format($data['total_price']); ?></p>
        <p><strong>Metode:</strong> <?php echo $data['payment_method']; ?></p>
        <p><strong>Kode Tiket:</strong> <?php echo $data['ticket_code']; ?></p>
        <p><strong>Status:</strong> <?php echo $data['status']; ?></p>
    </div>

    <a href="history.php" class="btn btn-warning mt-3">Lihat Riwayat</a>
</div>

</body>
</html>