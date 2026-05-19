<?php include 'config.php';

if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    mysqli_query($conn, "INSERT INTO users VALUES(NULL,'$user','$pass','user')");
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register EasyTix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card bg-secondary p-4" style="width: 400px;">
        <h3 class="text-center mb-3">Register EasyTix</h3>

        <form method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button name="register" class="btn btn-warning w-100">Register</button>
        </form>

        <p class="mt-3 text-center">
            Sudah punya akun? <a href="login.php" class="text-warning">Login</a>
        </p>
    </div>
</div>

</body>
</html>