<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Announcements</title></head>
<body>
<h2>Announcements</h2>
<?php
$result = mysqli_query($conn, "SELECT * FROM announcements");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<h3>{$row['title']}</h3><p>{$row['message']}</p><hr>";
}
?>
</body>
</html>