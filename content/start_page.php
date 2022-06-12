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
Name: start_page.php
Purpose: This script opens an HTML page and prints out a page header.

It is accessed by an include statement in each page of the application.

*/

if (empty($page_title)) $page_title = "Netsloth Content";

// use the make_page_title() function (defined in /book/functions/basic.php)
// to get a version of the page title suitable for use in an HTML
// <title> tag.
$tag_title = make_page_title($page_title);

// The $this_username variable is set in header.php.

?>
<!DOCTYPE html>
<html>
<head>
<title><?=$tag_title;?></title>
</head>
<body>
<h5>Editing as <?=$this_username;?></h5>

<h2><?=$page_title;?></h2>

