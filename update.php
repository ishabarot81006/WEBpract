<?php
include "database.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn,
        "UPDATE students SET
        name='$name', email='$email', course='$course'
        WHERE id=$id");

    header("Location: dashboard.php");
}

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM students WHERE id=$id")
);
?>

<form method="post">
    <input type="text" name="name" value="<?= $data['name'] ?>">
    <input type="email" name="email" value="<?= $data['email'] ?>">
    <input type="text" name="course" value="<?= $data['course'] ?>">
    <button name="update">Update</button>
</form>
