<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
?>
<h2>Admin Dashboard</h2>
<form method="POST">
<input type="text" name="title" placeholder="Title"><br><br>
<textarea name="message" placeholder="Message"></textarea><br><br>
<button name="post">Post</button>
</form>
<?php
if (isset($_POST['post'])) {
    $t = $_POST['title'];
    $m = $_POST['message'];
    mysqli_query($conn, "INSERT INTO announcements (title, message) VALUES ('$t','$m')");
    echo "Posted";
}
?>
<a href="logout.php">Logout</a>