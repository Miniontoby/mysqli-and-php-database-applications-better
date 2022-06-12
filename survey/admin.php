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
Application: Survey
Described in: Chapter 9
Name: admin.php
Purpose: This is the starting point for administering the survey. 
It displays links to the other admin pages, and a link to the
main survey page (index.php).

It is accessed either directly by the user, or through
the 'Admin Page' link at the bottom of the other admin pages.

This script will not run unless the user has successfully logged in.

*/

include("header.php"); 
include("authenticate.php"); 

$page_title = "Survey Administration";
include("start_page.php");
?>

<ul>
<li> <a href="admin_questions.php">Edit survey questions</a>
<li> <a href="admin_block.php">Block/unblock domains</a>
<li> <a href="admin_get_winner.php">Get a winner for weekly prize</a>
<li> <a href="admin_winners.php">Update info for previous winners</a>
</ul>

<a href="index.php">Go to main survey page</a>

<?php include("end_page.php"); ?>
