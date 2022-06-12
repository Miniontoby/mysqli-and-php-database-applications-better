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
Application: Problem Tracking
Described in: Chapter 13
Name: header.php
Purpose: This is the standard header script for the application.

If the constant LOADED_HEADER is not defined, this script will
include the definitions of the standard functions used by all of
these example applications; connect to the MySQL tracking database;
and include definitions of the functions used by this particular application.

In any case, it sets the $default_page_title variable.

It is accessed by an include statement at the top of every page
in this application.

*/

if (!defined("LOADED_HEADER")) {
	include ("../functions/charset.php");
	include ("../functions/basic.php");
	dbconnect("tracking");
	include ("functions.php");

	define("LOADED_HEADER", "yes");
}
$default_page_title = "Bricks &amp; Mortar Problem Tracking";
?>
