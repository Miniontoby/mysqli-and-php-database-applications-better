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
Name: start_page.php
Purpose: This script opens an HTML page and prints out navigational links.

It is accessed by an include statement in header.php.

*/

if (empty($page_title)) $page_title = "Display Topics";

// the value of the HTML <title> tag shouldn't contain any HTML tags or
// entities, because they will be printed out literally in the title
// area of the browser window. use the cleanup_text() function (defined
// in /book/functions/base.php) to remove them.
$tag_title = cleanup_text($page_title);
?>
<!DOCTYPE html>
<html>
<head>
<title><?=$tag_title;?></title>
</head>
<body>

<p>
<a href="index.php">topic list</a> |
<a href="write_topic.php">new topic</a>
<br>
<br>
</p>

