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
Application: Catalog
Described in: Chapter ?
Name: start_page.php
Purpose: This script begins an HTML page and prints out the page title.

It is accessed by an include statement in each page of the application.


P.S. I somehow lost the actual header, so I just tried to create one here...
*/

if (empty($page_title)) { $page_title = "BagO'Stuff Catalog"; }
$tag_title = cleanup_text($page_title);
?>
<!DOCTYPE html>
<html>
<head>
<title><?=$tag_title;?></title>
</head>
<body>

<h2><?=$page_title;?></h2>
