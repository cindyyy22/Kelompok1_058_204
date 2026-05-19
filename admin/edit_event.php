<?php 
include '../config.php';


if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}


$id = (int) $_GET['id'];


$result = mysqli_query($conn, "SELECT * FROM events WHERE id=$id");

if(mysqli_num_rows($result) == 0){
    echo "Event tidak ditemukan!";
    exit;
}

$data = mysqli_fetch_assoc($result);


if(isset($_POST['update'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $date = $_POST['date'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $price = (int) $_POST['price'];
    $status = $_POST['status'];

    $query = mysqli_query($conn, "UPDATE events SET
        title='$title',
        category='$category',
        date='$date',
        location='$location',
        price='$price',
        status='$status'
        WHERE id=$id
    ");

    if($query){
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Gagal update data!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2>Edit Event</h2>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <input name="title" value="<?php echo $data['title']; ?>" class="form-control mb-3">
        <input name="category" value="<?php echo $data['category']; ?>" class="form-control mb-3">
        <input name="date" type="date" value="<?php echo $data['date']; ?>" class="form-control mb-3">
        <input name="location" value="<?php echo $data['location']; ?>" class="form-control mb-3">
        <input name="price" value="<?php echo $data['price']; ?>" class="form-control mb-3">

        <select name="status" class="form-control mb-3">
            <option value="trending" <?php if($data['status']=='trending') echo 'selected'; ?>>Trending</option>
            <option value="past" <?php if($data['status']=='past') echo 'selected'; ?>>Past</option>
        </select>

        <button name="update" class="btn btn-warning">Update</button>
    </form>
</div>

</body>
</html>