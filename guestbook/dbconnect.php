<?php
include("../config.php");
if (!($mylink = mysqli_connect($dbhost, $dbuser, $dbpassword))) {
	print "<h3>could not connect to database</h3>\n";
	exit;
}
mysqli_select_db($mylink, "guestbook");
?>
