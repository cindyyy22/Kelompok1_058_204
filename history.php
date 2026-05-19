<?php 
include 'config.php';

$user_id = $_SESSION['user']['id'];

$result = mysqli_query($conn, "
SELECT orders.*, events.title 
FROM orders 
JOIN events ON orders.event_id = events.id
WHERE user_id=$user_id
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat Pesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2>Riwayat Pesanan</h2>

    <table class="table table-dark">
        <tr>
            <th>Event</th>
            <th>Total</th>
            <th>Status</th>
            <th>Kode</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['title']; ?></td>
            <td>Rp <?php echo number_format($row['total_price']); ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['ticket_code']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>