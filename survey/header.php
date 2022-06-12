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
Application: Survey
Described in: Chapter 9
Name: header.php
Purpose: This is the standard header file for the survey.

If the constant LOADED_HEADER is not defined, this script will
include the basic function files used by all of these examples,
connects to the MySQL survey database, and define functions used
in this example. It will also check to see if the user is
coming from a blocked domain. If so, the script prints out
an error and exits.

It is accessed by an include statement at the beginning of each
page in this application.

*/

if (!defined("LOADED_HEADER")) {
	include "../functions/charset.php";
	include "../functions/basic.php";
	dbconnect("survey");
	include "functions.php";

	define("LOADED_HEADER", "yes");
}

// check to see if the user is coming from a domain that is listed
// as currently blocked in the blocked_domains database table,
// as specified by the Apache global variable $REMOTE_HOST.
// if it is, print out an error and exit.

//set_method_variable_value($_SERVER, ['REMOTE_HOST']);
$query_debug = 0;
$result = safe_query("select 1 from blocked_domains where '$REMOTE_HOST' like concat('%',domain) and release_dt is null");

if ($result && mysqli_num_rows($result) > 0) {
	print "<h2>sorry - your domain has been blocked from this page</h2>\n";
	exit;
}

?>
