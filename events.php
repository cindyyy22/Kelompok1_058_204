<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Events - EasyTix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container my-5">
    <h2>Trending Events</h2>
    <div class="row">

    <?php
    $result = mysqli_query($conn, "SELECT * FROM events");
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <div class="col-md-4 mb-4">
            <div class="card bg-secondary text-white">
                <img src="assets/images/<?php echo $row['image']; ?>" class="card-img-top">
                <div class="card-body">
                    <h5><?php echo $row['title']; ?></h5>
                    <p><?php echo $row['date']; ?> | <?php echo $row['location']; ?></p>
                    <p>Rp <?php echo number_format($row['price']); ?></p>
                </div>
            </div>
        </div>
    <?php } ?>

    </div>
</div>

</body>
</html>