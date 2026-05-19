<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>EasyTix</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f0a1f;
            color: white;
            scroll-behavior: smooth;
        }
        .section {
            padding: 80px 0;
        }
        .card {
            position: relative;
        }
        .card img {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 fixed-top">
    <a class="navbar-brand text-warning fw-bold" href="#">EasyTix</a>

    <div class="ms-auto">
        <a href="#trending" class="btn btn-outline-warning me-2">Events</a>

        <?php if(isset($_SESSION['user'])) { ?>
            <span class="me-3">Hi, <?php echo $_SESSION['user']['username']; ?></span>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php } else { ?>
            <a href="login.php" class="btn btn-warning">Login</a>
        <?php } ?>
    </div>
</nav>


<section class="hero p-0">

<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    
    <div class="carousel-inner">

        
        <div class="carousel-item active">
            <div class="d-flex align-items-center justify-content-center text-center"
                 style="height: 100vh; background: url('assets/images/slide1.jpg') center/cover;">
                
                <div>
                    <h1 style="font-size: 70px; font-weight: bold;">
                        Every Great Event <br>
                        There's <span class="text-warning">EasyTix</span>
                    </h1>
                    <a href="#trending" class="btn btn-warning mt-4">Explore Events</a>
                </div>

            </div>
        </div>

        
        <div class="carousel-item">
            <div class="d-flex align-items-center justify-content-center text-center"
                 style="height: 100vh; background: url('assets/images/slide2.jpg') center/cover;">
                
                <div>
                    <h1 style="font-size: 70px; font-weight: bold;">
                        Experience The Best <br>
                        <span class="text-warning">Concert & Orchestra</span>
                    </h1>
                </div>

            </div>
        </div>

       
        <div class="carousel-item">
            <div class="d-flex align-items-center justify-content-center text-center"
                 style="height: 100vh; background: url('assets/images/slide3.jpg') center/cover;">
                
                <div>
                    <h1 style="font-size: 70px; font-weight: bold;">
                        Book Your Seat <br>
                        <span class="text-warning">Now</span>
                    </h1>
                </div>

            </div>
        </div>

    </div>

</div>
</section>


<section id="trending" class="section container">
    <h2 class="mb-4">Trending Events</h2>
    <div class="row">

    <?php
$result = mysqli_query($conn, "
SELECT * FROM events 
WHERE title IN ('Coldplay Concert', 'Romance Dawn One Piece')
");

while ($row = mysqli_fetch_assoc($result)) {
?>

        <div class="col-md-4 mb-4">
            <div class="card bg-secondary text-white">
                <img src="assets/images/<?php echo $row['image']; ?>" class="card-img-top">

                <div class="card-body">
                    <h5><?php echo $row['title']; ?></h5>
                    <p><?php echo $row['date']; ?> | <?php echo $row['location']; ?></p>
                    <p>Rp <?php echo number_format($row['price']); ?></p>

                    <a href="order.php?id=<?php echo $row['id']; ?>" class="btn btn-warning w-100">
                        Get Tickets
                    </a>
                </div>
            </div>
        </div>

    <?php } ?>

    </div>
</section>


<section class="section bg-dark">
    <div class="container">
        <h2 class="mb-4">Past Events</h2>
        <div class="row">

        <?php
        $result = mysqli_query($conn, "
        SELECT * FROM events
        WHERE title NOT IN ('Coldplay Concert', 'Romance Dawn One Piece')
        ORDER BY date ASC
        LIMIT 6
        ");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

            <div class="col-md-4 mb-4">
                <div class="card bg-secondary text-white"
                     onclick="showModal()"
                     style="cursor:pointer;">

                    <span class="badge bg-danger position-absolute m-2">PAST</span>

                    <img src="assets/images/<?php echo $row['image']; ?>" class="card-img-top">

                    <div class="card-body">
                        <h5><?php echo $row['title']; ?></h5>
                        <p><?php echo $row['location']; ?></p>
                    </div>
                </div>
            </div>

        <?php } ?>

        </div>
    </div>
</section>


<section class="section text-center">
    <div class="container">
        <h2>About EasyTix</h2>
        <p class="mt-3">
            EasyTix adalah platform penjualan tiket konser dan orchestra yang memudahkan pengguna 
            menemukan event terbaik dengan cepat dan mudah.
        </p>
    </div>
</section>


<footer class="bg-dark text-center p-4">
    <p>© 2026 EasyTix</p>
</footer>


<div class="modal fade" id="endedModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-white text-center p-4">
        <h4>Event Ended!</h4>
        <p>Event has ended.</p>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showModal(){
    var myModal = new bootstrap.Modal(document.getElementById('endedModal'));
    myModal.show();
}
</script>

</body>
</html>