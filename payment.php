<?php 
include 'config.php';

$id = $_GET['id'];

if(isset($_POST['pay'])){
    $method = $_POST['method'];

    mysqli_query($conn, "UPDATE orders 
    SET status='paid', payment_method='$method' 
    WHERE id=$id");

    header("Location: invoice.php?id=$id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2>Pilih Metode Pembayaran</h2>

    <form method="POST">
        <select name="method" class="form-control mb-3">
            <option value="BCA">BCA</option>
            <option value="OVO">OVO</option>
            <option value="GoPay">GoPay</option>
        </select>

        <button name="pay" class="btn btn-success">Bayar Sekarang</button>
    </form>
</div>

</body>
</html>