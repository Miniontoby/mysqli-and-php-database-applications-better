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
Purpose: This script is the standard header file for the content site
produced by this application. If the constant LOADED_HEADER is not
defined, it includes the basic functions used by these examples,
connects to the MySQL netsloth database, and defines functions
used by the content site.

It is accessed by include statements in index.php and story.php.

*/

if (!defined("LOADED_HEADER")) {
	include ("../functions/charset.php");
	include ("../functions/basic.php");
	dbconnect("netsloth");

	function fetch_story ($story_id = "") { return fetch_record("stories", "story_id", $story_id); }
	function fetch_author ($author_id = "") { return fetch_record("authors", "author_id", $author_id); }
	define("LOADED_HEADER", "yes");
}
?>
