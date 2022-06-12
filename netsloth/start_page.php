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
Purpose: This script opens an HTML page and includes the Netsloth
logo and ads.

It is accessed by an include statement in index.php and story.php.

*/

if (empty($page_title)) $page_title = "Netsloth";

// use the make_page_title() function (defined in /book/functions/basic.php)
// to remove HTML tags & entities from the page title, to make it suitable
// for use in an HTML <title> tag.
$tag_title = make_page_title($page_title);

?>
<!DOCTYPE html>
<html>
<head>
<title><?=$tag_title;?></title>
</head>
<body>
<header>
<?php
include "meta/ads.htmlf";
include "meta/logo.htmlf";
?>
</header>
