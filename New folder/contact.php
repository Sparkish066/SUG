<?php include 'db.php';
if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $message = $_POST['message'];
    mysqli_query($conn, "INSERT INTO feedback (name, message) VALUES ('$name', '$message')");
    echo "Message sent";
}
?>
<form method="POST">
<input type="text" name="name" placeholder="Your Name" required><br><br>
<textarea name="message" placeholder="Your Message" required></textarea><br><br>
<button name="send">Send</button>
</form>