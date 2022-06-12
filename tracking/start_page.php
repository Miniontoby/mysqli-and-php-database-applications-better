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
Name: start_page.php
Purpose: This script sets the $page_title variable and opens an HTML page.

It is accessed by an include statement at the top of each page in
this application.

*/

if (empty($page_title)) {
	if (!empty($default_page_title))
		$page_title = $default_page_title;
	else
		$page_title = "Bricks &amp; Mortar Problem Tracking";
}

// use the make_page_title() function (defined in /book/functions/basic.php)
// to strip out any HTML tags or entities from $page_title, to make it
// suitable for the HTML <title> tag.
$tag_title = make_page_title($page_title);

?>
<!DOCTYPE html>
<html>
<head>
<title><?=$page_title;?></title>
<link rel='stylesheet' href='style.css'>
</head>
<body>

<h2><?=$page_title;?></h2>
