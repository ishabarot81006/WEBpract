<?php
session_start();
include "database.php";


if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,
        "SELECT * FROM users WHERE username='$u' AND password='$p'");

    if (mysqli_num_rows($q) == 1) {
        $_SESSION['user'] = $u;
        header("Location: dashboard.php");
    } else {
        echo "Invalid login";
    }
}
?>

<form method="post" onsubmit="return validateForm()">
    <input type="text" id="username" name="username" placeholder="Username" required>
    <input type="password" id="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>



<script src="script.js"></script>
