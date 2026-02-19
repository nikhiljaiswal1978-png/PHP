<?php
include 'db.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname = $_POST["username"];
    $pass = $_POST["password"];
    $sql = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $sql->bind_param("s", $uname);
    $sql->execute();
    $sql->store_result();
    if ($sql->num_rows > 0) {
        $sql->bind_result($id, $hashed_password); 
        $sql->fetch();
        if (password_verify($pass, $hashed_password)) {
            $_SESSION['username'] = $uname;
            $_SESSION['user_id'] = $id; 
            header("Location: home.php");
            exit();
        } else {
            echo "<script>alert('Invalid Password');</script>";
            exit();
        }
    } else {
        echo "<script>alert('Username not found');</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">User Login</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>
