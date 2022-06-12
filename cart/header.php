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
Application: Shopping Cart
Described in: Chapter 14
Name: header.php
Purpose: This is the standard header script for the application.

If the constant LOADED_HEADER is undefined, this script will
include the basic functions used by these examples, connect
to the MySQL catalog database, and then include the function
and class definitions specific to this application.

It is accessed by an include statement in every page of this application.

*/

if (!defined("LOADED_HEADER")) {
	include "../functions/charset.php";
	include "../functions/basic.php";
	dbconnect("catalog");
	include "functions.php";
	include "classes.php";
        ini_set('display_errors', 2);

	// ccval.php contains the CCVal function written by Alan Little of Holotech Enterprises, and saved us a lot of work.
	include "ccval.php";

	if (isset($_GET['sessid'])) session_id($_GET['sessid']);
	session_start();
	set_method_variable_value($_SESSION, ['cart', 'last_item', 'email']);

	define("LOADED_HEADER", "yes");
}
?>
