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
Name: start_page.php
Purpose: This script begins an HTML page and prints out the page title.

It is accessed by an include statement in each page of the application.

*/

if (empty($page_title)) $page_title = "BagO'Stuff Catalog";

// use the make_page_title() function (defined in /book/functions/basic.php) to remove any HTML tags or entities from the page title, to make
// it suitable for use in an HTML <title> tag.
$tag_title = make_page_title($page_title);

?>
<!DOCTYPE html>
<html>
<head>
<title><?=$tag_title;?></title>
</head>
<body>

<h2><?=$page_title;?></h2>
