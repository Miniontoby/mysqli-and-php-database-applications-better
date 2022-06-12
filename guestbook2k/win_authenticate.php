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
Application: Guestbook2K
Described in: Chapter 8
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

session_register("PHP_AUTH_USER");
session_register("PHP_AUTH_PW");
session_register("valid_user");

if (empty($valid_user) && !empty($PHP_AUTH_USER)) {
	// if we don't have a valid user name and we do have PHP_AUTH_USER,
	// check it against the database
	$query = "select username from guestbook_admin where password = password(lower('$PHP_AUTH_PW')) and username = lower('$PHP_AUTH_USER')";
	$result = safe_query($query);
	if ($result) { list($valid_user) = mysqli_fetch_row($result); }
}
if (empty($valid_user)) {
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
Password: <input type=text name="PHP_AUTH_PW" value="$PHP_AUTH_PW">
<br>
<input type=submit>
</form>
EOQ;
	exit;
}
print "<p><b>Editing as $PHP_AUTH_USER</b></p>\n";
?>
