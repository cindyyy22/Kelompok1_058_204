<?php include '../config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2>Admin Dashboard</h2>

    <a href="add_event.php" class="btn btn-warning mb-3">+ Tambah Event</a>
    <a href="../logout.php" class="btn btn-danger mb-3">Logout</a>

    <table class="table table-dark table-striped">
        <tr>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM events");
        while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <<td>

    <a href="edit_event.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="delete_event.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm">
       Hapus
    </a>

</td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>