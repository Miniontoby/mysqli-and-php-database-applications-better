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
Application: Guestbook2K
Described in: Chapter 8
Name: start_page.php
Purpose: Begin the HTML page and print out a standard header.

This script should be called by all the pages in this example.
The pages can define the page_title variable to change the page
title and header from the default.

*/

if (empty($page_title)) $page_title = "Welcome to my Guest Book!";
?>
<!DOCTYPE html>
<html>
<head>
<title><?=$page_title;?></title>
</head>
<body>

<h2><?=$page_title;?></h2>

