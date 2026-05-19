<?php 
include 'config.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);
        $_SESSION['user'] = $data;

        if($data['role'] == 'admin'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit; 
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - EasyTix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card bg-secondary p-4" style="width: 400px;">
        <h3 class="text-center mb-3">Login EasyTix</h3>

        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button name="login" class="btn btn-warning w-100">Login</button>
        </form>

        <p class="mt-3 text-center">
            Belum punya akun? <a href="register.php" class="text-warning">Register</a>
        </p>
    </div>
</div>

</body>
</html>