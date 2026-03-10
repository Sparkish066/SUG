<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>CATUC SUG</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>CATUC Students' Union Government</h1>
<nav>
<a href="index.php">Home</a>
<a href="about.php">About</a>
<a href="events.php">Announcements</a>
<a href="contact.php">Contact</a>
<a href="login.php">Admin</a>
</nav>
</header>

<h2>Latest Announcements</h2>
<?php
$result = mysqli_query($conn, "SELECT * FROM announcements ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='card'><h3>{$row['title']}</h3><p>{$row['message']}</p></div>";
}
?>
</body>
</html>