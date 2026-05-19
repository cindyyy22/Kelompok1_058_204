<?php 
include '../config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../login.php");
}

if(isset($_POST['submit'])){

    mysqli_query($conn, "
    INSERT INTO events(title, category, date, location, price, image)
    VALUES(
        '$_POST[title]',
        '$_POST[category]',
        '$_POST[date]',
        '$_POST[location]',
        '$_POST[price]',
        'concert.jpg'
    )
    ");

    $success = "Event berhasil ditambahkan!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #0f0a1f;
            color: white;
        }

        .card{
            background: #19142e;
            border: none;
            border-radius: 15px;
        }

        .form-control{
            background: #2d2747;
            border: 1px solid #3f3764;
            color: white;
        }

        .form-control:focus{
            background: #2d2747;
            color: white;
            box-shadow: none;
            border: 1px solid #ffc107;
        }

        .form-control::placeholder{
            color: #b8b8b8;
        }

        label{
            color: white;
            font-weight: 500;
        }

        select{
            color: white !important;
        }

        input[type="date"]{
            color: white;
        }

        .btn-warning{
            font-weight: bold;
        }

    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card p-4 mx-auto" style="max-width:600px;">

        <h2 class="mb-4 text-warning">
            Tambah Event
        </h2>

        <?php if(isset($success)) { ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label class="mb-1">Judul Event</label>
            <input 
                type="text"
                name="title" 
                class="form-control mb-3" 
                placeholder="Masukkan judul event"
                required
            >

            <label class="mb-1">Kategori</label>

            <select name="category" class="form-control mb-3">

                <option value="Concert">
                    Concert
                </option>

                <option value="Orchestra">
                    Orchestra
                </option>

                <option value="Anime Show">
                    Anime Show
                </option>

            </select>

            <label class="mb-1">Tanggal Event</label>

            <input 
                type="date"
                name="date" 
                class="form-control mb-3"
                required
            >

            <label class="mb-1">Lokasi</label>

            <input 
                type="text"
                name="location" 
                class="form-control mb-3" 
                placeholder="Masukkan lokasi"
                required
            >

            <label class="mb-1">Harga Ticket</label>

            <input 
                type="number"
                name="price" 
                class="form-control mb-4" 
                placeholder="Masukkan harga"
                required
            >

            <button 
                name="submit" 
                class="btn btn-warning w-100"
            >
                Tambah Event
            </button>

        </form>

        <a href="dashboard.php" class="btn btn-outline-light mt-3">
            Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>