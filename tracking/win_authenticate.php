<?php
/*
********************************************************
*** This script from MySQL/PHP Database Applications ***
***         by Jay Greenspan and Brad Bulger         ***
***                                                  ***
***   You are free to resuse the material in this    ***
***   script in any manner you see fit. There is     ***
***   no need to ask for permission or provide       ***
***   credit.                                        ***
********************************************************
*/

/*
Application: Catalog
Described in: Chapter 10
Name: win_authenticate.php
Purpose: Validate user name and password against the database,
using PHP sessions.

This code can be used on installations where PHP is not running as an Apache 
module. 

*/

// PHP_AUTH_USER and PHP_AUTH_PW are the session variables where we will
// store the user's name & password. (We're using the names of the global
// variables that would be created by PHP if we using HTTP authentication.
// This is so that other files in this application need not concern
// themselves with how authentication is being performed.)

// valid_user is the session variable that will be filled in if the
// check against the database is successful.

$PHP_AUTH_USER = $_POST['PHP_AUTH_USER'] or $_SERVER['PHP_AUTH_USER'];
$PHP_AUTH_PW = $_POST['PHP_AUTH_PW'] or $_SERVER['PHP_AUTH_PW'];
$PHP_SELF = $_POST['PHP_SELF'] or $_SERVER['PHP_SELF'];
$valid_user = $_POST['valid_user'] or $_SERVER['valid_user'];

if (empty($valid_user) && !empty($PHP_AUTH_USER))
{
	if(strstr($PHP_SELF, "admin"))
	{
		$table = "tracking_admin";
	} else {
		$table = "staff";
	}
	// if we don't have a valid user name and we do have PHP_AUTH_USER,
	// check it against the database
	$query = "select username from $table 
		where password = " . md5(strtolower('$PHP_AUTH_PW')) . "
			and username = strtolower('$PHP_AUTH_USER')";
	$result = safe_query($query);
	if ($result) { list($valid_user) = mysqli_fetch_row($result); }
}
if (empty($valid_user))
{
	// if we don't have a valid user name, print a form to get one
	// and exit
	print <<<EOQ
<h2>$realm</h2>
<h2>Guest Book Administration</h2>
<p>
You must enter a valid name & password to access this function.
</p>
<form method=post>
Username: <input type=text name="PHP_AUTH_USER" value="$PHP_AUTH_USER">
<br>
Password: <input type=password name="PHP_AUTH_PW" value="$PHP_AUTH_PW">
<br>
<input type=text name="valid_user" value="yes" hidden>
<input type=submit>
</form>
EOQ;
	exit;
}
print "<p><b>Editing as $PHP_AUTH_USER</b></p>\n";
?>
