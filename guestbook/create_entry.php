<?php
include("dbconnect.php");
foreach ($_POST as $key => $val) { $$key = $val; }
if ($submit == "Sign!") {
	$query = "insert into guestbook (name,location,email,url,comments) values ('$name', '$location', '$email', '$url', '$comments')";
	mysqli_query($mylink, $query);
?>
<h2>Thanks!!</h2>
<h2><a href="view.php">View My Guest Book!!!</a></h2>
<?php
}
else include("sign.php");
?>
