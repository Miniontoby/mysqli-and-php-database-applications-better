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
Name: header.php
Purpose: This script is the standard header file for the application.
It calls an appropriate authorization script to validate the user's
access to the current page.

It is accessed by an include statement at the top of every page in
the application.

*/

if (!defined("LOADED_HEADER")) {
	include "../functions/charset.php";
	include "../functions/basic.php";
	include "functions.php";
	define("LOADED_HEADER", "yes");
}

global $authentication;
if ($authentication == "admin") {
	// we use the 'admin' authentication scheme in the admin pages. call the script that validates users as having administrative access.
	include "admin_authenticate.php";
} else {
	// use the default authentication script. this verifies the user as having a valid MySQL username and password.
	include "authenticate.php";
}

// store the PHP global variable $PHP_AUTH_USER, set by the above authentication scripts, in the $this_username global variable.
$this_username = $PHP_AUTH_USER;

?>
