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
Application: Threaded Discussion
Described in: Chapter 12
Name: header.php
Purpose: This script is the standard header for this application.

If the global variable $loaded_header is empty, this script will connect
to the MySQL discussion database and include the files defining the
standard basic functions used by all the examples, as well as functions
specific to this application.

This script is accessed by being included at the top of every page
in this application.
*/

if (empty($loaded_header)) {
	include "../functions/charset.php";
	include "../functions/basic.php";
	dbconnect("discussion");
	include "functions.php";

	// we use the global variable $loaded_header to note that
	// we've already been here, to prevent attempts to redefine
	// the functions declared by the included files.
	$loaded_header = "yes";
}
?>
