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
Application: Content Management
Described in: Chapter 11
Name: authenticate.php
Purpose: This script attempts to connect to MySQL with the given username
and password, and then select the netsloth database. If the connection
attempt fails, the user is re-prompted for correct information. If they
cancel the attempt, the script exits.  It also allows a user to log in
again with a different username and password from the one they have at present.

It is accessed by an include statement in header.php.

*/

$realm = "Netsloth Content";
$errmsg = "You must enter a valid name & password to access this function";
set_method_variable_value($_POST, ['olduser', 'newuser']);

// when used to re-connect to MySQL with a new username,
// the $newuser variable is set to "Log In As New User", and the $olduser
// variable has been set to the current value of the PHP global variable
// $PHP_AUTH_USER.  when the authenticate() function (defined in
// /book/functions/basic.php) is called, PHP resets the value of
// $PHP_AUTH_USER to the new username supplied by the user. at this
// point, $olduser (still set to the old value) is no longer equal to
// $PHP_AUTH_USER, and the script attempts to connect to MySQL.

// if the user is simply logging in for the first time, the $newuser
// variable has no value.
if (empty($PHP_AUTH_USER) || (!empty($newuser) && $olduser == $PHP_AUTH_USER)){
	$what = empty($PHP_AUTH_USER) ? "login" : "newuser($newuser,$olduser)";
	authenticate($realm,$errmsg.":$what");
}

// if the attempt to connect to MySQL fails, the authenticate() funtion
// is called again.  the '@' symbol suppresses any error message from
// mysqli_connect().
$mylink = @mysqli_connect("localhost", $PHP_AUTH_USER, $PHP_AUTH_PW) or authenticate($realm,"Could not login to db as $PHP_AUTH_USER");

// at this point, if the script is still running, the connection attempt
// was successful. select the netsloth database.
mysqli_select_db($mylink, "netsloth");

?>
