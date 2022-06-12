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
Name: authenticate.php
Purpose: Validate user name and password against the database,
using HTTP authentication.

This code uses the authenticate() function, declared in
/book/functions/basic.php. Because this function uses HTTP headers to get
the user name & password, this file must be included before any output
- even a blank line or space - is sent to the browser.

This code only works when PHP is running as an Apache module. If you
are running the CGI version, or using a different server, try using the
win_authenticate.php file instead.

*/


// realm is the label that will appear in the pop-up window that
// asks for name and address.
// errmsg is the text that will be displayed if the user hits the 'Cancel'
// button in the pop-up
$realm = "Guest Book Administration";
$errmsg = "You must enter a valid name & password to access this function";

// PHP_AUTH_USER and PHP_AUTH_PW are global variables supplied by
// PHP, corresponding to the user name & password the user has entered
// in the pop-up window created by an HTTP authentication header. If no
// authentication header has ever been sent, these variables will be empty.
if(strstr(strtolower(PHP_OS),"win") && strtolower(PHP_OS) != "darwin") {
	include "win_authenticate.php";
	return;
}
if (empty($PHP_AUTH_USER)) // first time through - use authenticate() to request a user name & password
	authenticate($realm,$errmsg,"header");
else {
	$query = "select username from guestbook_admin where password = password(lower('{$PHP_AUTH_PW}')) and username = lower('{$PHP_AUTH_USER}')";
	$result = safe_query($query);
	if ($result) list($valid_user) = mysqli_fetch_row($result);

	// if the query didn't work at all (which shouldn't happen), or ran but
	// didn't find a match for the user name & password, $valid_user will
	// not be set to anything. if this is so, have the user try again.
	if (!$result || empty($valid_user))
		authenticate($realm,$errmsg,"query");
}
print "<p><b>Editing as $PHP_AUTH_USER</b></p>\n";
?>
