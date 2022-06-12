<!DOCTYPE html>
<html>
<head>
<title>View - Simple Guestbook</title>
</head>
<body>
<h2>View My Guest Book!!</h2>

<?php
include("dbconnect.php");
$result = mysqli_query($mylink, "select * from guestbook");
if ($result) {
	while ($row = mysqli_fetch_array($result)) {
		print "<b>Name:</b> ${row['name']}<br><b>Location:</b> ${row['location']}<br><b>Email:</b> ${row['email']}<br>";
		print "<b>URL:</b> <a href='${row['url']}'>${row['url']}</a><br><b>Comments:</b> ${row['comments']}<br><br><br>";
	}
	mysqli_free_result($result);
}
?>

<h2><a href="sign.php">Sign My Guest Book!!</a></h2>

</body>
</html>
